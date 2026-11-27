from fastapi import APIRouter, UploadFile, File, Form, HTTPException, Query
from fastapi.responses import FileResponse
from typing import Optional, Dict, Any, Tuple
from collections import deque
import base64
import io
import math
import os
import uuid
import urllib.request
from PIL import Image, ImageFilter, ImageChops, ImageOps

router = APIRouter(prefix="/threed", tags=["3D"])

ROOT_DIR = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
PUBLIC_DIR = os.path.join(ROOT_DIR, "public")
MODELS_DIR = "/tmp/gilld_models" if os.environ.get("VERCEL") else os.path.join(os.path.dirname(os.path.dirname(os.path.abspath(__file__))), "data", "models")

# In-memory cache keyed by (image_url, remove_bg)
_RECONSTRUCT_CACHE: Dict[Tuple[str, bool], Dict[str, Any]] = {}


def _encode_png_data_uri(img: Image.Image) -> str:
    buf = io.BytesIO()
    img.save(buf, format="PNG", compress_level=4)
    b64 = base64.b64encode(buf.getvalue()).decode("ascii")
    return f"data:image/png;base64,{b64}"


def _encode_jpeg_data_uri(img: Image.Image, max_dim: int = 768, quality: int = 88) -> str:
    preview = img.convert("RGB")
    if max(preview.width, preview.height) > max_dim:
        preview.thumbnail((max_dim, max_dim), Image.Resampling.LANCZOS)
    buf = io.BytesIO()
    preview.save(buf, format="JPEG", quality=quality, optimize=True)
    b64 = base64.b64encode(buf.getvalue()).decode("ascii")
    return f"data:image/jpeg;base64,{b64}"


def _load_image_from_source(image_url: str) -> Image.Image:
    if image_url.startswith("data:image/"):
        _, b64_part = image_url.split(",", 1)
        raw = base64.b64decode(b64_part)
        return Image.open(io.BytesIO(raw))

    # Resolve local /assets/... files directly from disk without HTTP round-trip
    if image_url.startswith("/assets/"):
        rel = image_url.lstrip("/").replace("/", os.sep)
        local_pub = os.path.join(PUBLIC_DIR, rel)
        local_fe = os.path.join(ROOT_DIR, "frontend", "public", rel)
        for cand in (local_pub, local_fe):
            if os.path.exists(cand):
                return Image.open(cand)
        vercel_host = os.environ.get("VERCEL_PROJECT_PRODUCTION_URL") or os.environ.get("VERCEL_URL")
        if vercel_host:
            image_url = f"https://{vercel_host}{image_url}"

    req = urllib.request.Request(
        image_url,
        headers={
            "User-Agent": "Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 "
                          "(KHTML, like Gecko) Chrome/124.0.0.0 Safari/537.36"
        },
    )
    with urllib.request.urlopen(req, timeout=8) as resp:
        raw = resp.read()
    return Image.open(io.BytesIO(raw))


def _estimate_studio_mask_small(small_rgba: Image.Image, remove_bg: bool) -> Tuple[Image.Image, bool]:
    """
    Studio-safe background matting on a ~160px working grid.
    Only performs flood-fill cutout if the image has real alpha OR a uniform studio backdrop.
    Complex lifestyle scenes are kept intact so no jagged halos or pedestals appear.
    """
    w, h = small_rgba.size
    alpha_band = small_rgba.getchannel("A")
    min_a, max_a = alpha_band.getextrema()

    # Preserve existing transparency
    if min_a < 200 and max_a > 220:
        return alpha_band, True

    if not remove_bg:
        return Image.new("L", (w, h), 255), False

    rgb = small_rgba.convert("RGB")
    px = list(rgb.getdata())

    # Sample perimeter ring to test backdrop uniformity
    border_samples = []
    for x in range(w):
        border_samples.append(px[x])
        border_samples.append(px[(h - 1) * w + x])
    for y in range(1, h - 1):
        border_samples.append(px[y * w])
        border_samples.append(px[y * w + (w - 1)])

    n_b = len(border_samples)
    bg_r = sum(c[0] for c in border_samples) / n_b
    bg_g = sum(c[1] for c in border_samples) / n_b
    bg_b = sum(c[2] for c in border_samples) / n_b

    diffs = [math.sqrt((c[0] - bg_r) ** 2 + (c[1] - bg_g) ** 2 + (c[2] - bg_b) ** 2) for c in border_samples]
    diffs_sorted = sorted(diffs)
    median_diff = diffs_sorted[len(diffs_sorted) // 2]

    # Complex / lifestyle background check: do NOT hack jagged chunks out of busy scenes
    if median_diff >= 28.0:
        return Image.new("L", (w, h), 255), False

    tol = max(20.0, min(34.0, 22.0 + median_diff * 0.5))
    tol_sq = tol * tol

    visited = bytearray(w * h)
    q = deque()

    def try_seed(idx: int):
        if visited[idx]:
            return
        r, g, b = px[idx]
        d2 = (r - bg_r) ** 2 + (g - bg_g) ** 2 + (b - bg_b) ** 2
        if d2 <= tol_sq * 1.1:
            visited[idx] = 1
            q.append(idx)

    for x in range(w):
        try_seed(x)
        try_seed((h - 1) * w + x)
    for y in range(1, h - 1):
        try_seed(y * w)
        try_seed(y * w + (w - 1))

    while q:
        idx = q.popleft()
        x = idx % w
        y = idx // w
        for nx, ny in ((x - 1, y), (x + 1, y), (x, y - 1), (x, y + 1)):
            if 0 <= nx < w and 0 <= ny < h:
                nidx = ny * w + nx
                if not visited[nidx]:
                    nr, ng, nb = px[nidx]
                    d_bg = (nr - bg_r) ** 2 + (ng - bg_g) ** 2 + (nb - bg_b) ** 2
                    if d_bg <= tol_sq:
                        visited[nidx] = 1
                        q.append(nidx)

    fg_count = (w * h) - sum(visited)
    fg_ratio = fg_count / max(w * h, 1)

    if fg_ratio < 0.08 or fg_ratio > 0.98:
        return Image.new("L", (w, h), 255), False

    # Also clear enclosed smooth backdrop pockets (e.g., inside closed handle / shoulder strap loops)
    # Only target ultra-smooth regions matching exact backdrop RGB so ivory leather highlights stay 100% intact.
    inner_tol_sq = 14.0 * 14.0
    inner_visited = bytearray(w * h)
    for sy in range(1, h - 1):
        for sx in range(1, w - 1):
            sidx = sy * w + sx
            if visited[sidx] or inner_visited[sidx]:
                continue
            sr, sg, sb = px[sidx]
            if (sr - bg_r) ** 2 + (sg - bg_g) ** 2 + (sb - bg_b) ** 2 > inner_tol_sq:
                continue
            # Require very flat local neighborhood at seed
            flat = True
            for nx, ny in ((sx - 1, sy), (sx + 1, sy), (sx, sy - 1), (sx, sy + 1)):
                nr, ng, nb = px[ny * w + nx]
                if abs(nr - sr) + abs(ng - sg) + abs(nb - sb) > 12:
                    flat = False
                    break
            if not flat:
                continue

            comp = []
            iq = deque([sidx])
            inner_visited[sidx] = 1
            while iq:
                cidx = iq.popleft()
                comp.append(cidx)
                cx = cidx % w
                cy = cidx // w
                cr, cg, cb = px[cidx]
                for nx, ny in ((cx - 1, cy), (cx + 1, cy), (cx, cy - 1), (cx, cy + 1)):
                    if 0 <= nx < w and 0 <= ny < h:
                        nidx = ny * w + nx
                        if not visited[nidx] and not inner_visited[nidx]:
                            nr, ng, nb = px[nidx]
                            d_bg = (nr - bg_r) ** 2 + (ng - bg_g) ** 2 + (nb - bg_b) ** 2
                            d_step = abs(nr - cr) + abs(ng - cg) + abs(nb - cb)
                            if d_bg <= (20.0 * 20.0) and d_step <= 18:
                                inner_visited[nidx] = 1
                                iq.append(nidx)

            # Only treat as enclosed strap/handle backdrop if it's a substantial smooth pocket
            # AND its enclosing perimeter is high-contrast against the backdrop (prevents eating ivory/white bags)
            if len(comp) >= 24:
                comp_set = set(comp)
                ring_total = 0
                ring_contrast = 0
                for cidx in comp:
                    cx = cidx % w
                    cy = cidx // w
                    for nx, ny in ((cx - 1, cy), (cx + 1, cy), (cx, cy - 1), (cx, cy + 1)):
                        if 0 <= nx < w and 0 <= ny < h:
                            nidx = ny * w + nx
                            if nidx not in comp_set and not visited[nidx]:
                                ring_total += 1
                                nr, ng, nb = px[nidx]
                                if (nr - bg_r) ** 2 + (ng - bg_g) ** 2 + (nb - bg_b) ** 2 > (32.0 * 32.0):
                                    ring_contrast += 1
                if ring_total > 0 and (ring_contrast / ring_total) >= 0.55:
                    for cidx in comp:
                        visited[cidx] = 1

    mask_bytes = bytes(0 if visited[i] else 255 for i in range(w * h))
    mask = Image.frombytes("L", (w, h), mask_bytes)
    mask = mask.filter(ImageFilter.GaussianBlur(radius=0.6))
    return mask, True


def _decontaminate_edges(rgba: Image.Image) -> Image.Image:
    """
    Bleeds nearest opaque foreground RGB into semi-transparent boundary pixels
    (10 < alpha < 235) using fast byte scan so only ~2k edge pixels are processed.
    """
    w, h = rgba.size
    alpha_bytes = rgba.getchannel("A").tobytes()
    px = rgba.load()

    updates = []
    for y in range(h):
        row_off = y * w
        for x in range(w):
            a = alpha_bytes[row_off + x]
            if 10 < a < 235:
                best_a = a
                best_rgb = None
                for dy in (-2, -1, 0, 1, 2):
                    ny = y + dy
                    if 0 <= ny < h:
                        nrow = ny * w
                        for dx in (-2, -1, 0, 1, 2):
                            nx = x + dx
                            if 0 <= nx < w:
                                na = alpha_bytes[nrow + nx]
                                if na > best_a:
                                    best_a = na
                                    best_rgb = px[nx, ny][:3]
                if best_rgb is not None and best_a >= 220:
                    updates.append((x, y, (best_rgb[0], best_rgb[1], best_rgb[2], a)))

    for x, y, val in updates:
        px[x, y] = val
    return rgba


def reconstruct_image_to_3d(
    img: Image.Image,
    remove_bg: bool = True,
    depth_strength: float = 0.55,
) -> Dict[str, Any]:
    """
    Luxury Studio 3D Pipeline (pure Python + Pillow).
    Produces a crisp, halo-free foreground cutout albedo_map (up to 768px)
    preserving 100% of the bag's authentic photography without lumpy Sobel artifacts.
    """
    rgba = ImageOps.exif_transpose(img).convert("RGBA")
    source_preview = _encode_jpeg_data_uri(rgba, max_dim=768, quality=90)

    work_img = rgba.copy()
    work_img.thumbnail((224, 224), Image.Resampling.BILINEAR)
    mask_small, bg_removed = _estimate_studio_mask_small(work_img, remove_bg=remove_bg)

    albedo_hi = rgba.copy()
    albedo_hi.thumbnail((768, 768), Image.Resampling.LANCZOS)

    if bg_removed:
        mask_hi = mask_small.resize(albedo_hi.size, Image.Resampling.BILINEAR).filter(ImageFilter.GaussianBlur(radius=0.9))
        orig_alpha = albedo_hi.getchannel("A")
        combined_alpha = ImageChops.darker(orig_alpha, mask_hi)
        albedo_hi.putalpha(combined_alpha)

        # Crop tightly around foreground with 8% studio breathing padding
        bbox = combined_alpha.point(lambda p: 255 if p > 24 else 0).getbbox()
        if bbox:
            bw = bbox[2] - bbox[0]
            bh = bbox[3] - bbox[1]
            pad_x = int(bw * 0.08)
            pad_y = int(bh * 0.08)
            crop_box = (
                max(0, bbox[0] - pad_x),
                max(0, bbox[1] - pad_y),
                min(albedo_hi.width, bbox[2] + pad_x),
                min(albedo_hi.height, bbox[3] + pad_y),
            )
            albedo_hi = albedo_hi.crop(crop_box)

        # Edge color decontamination on a crisp mid-res copy if large, or directly
        albedo_hi = _decontaminate_edges(albedo_hi)

    # Sample dominant foreground color (alpha > 128)
    sample_img = albedo_hi.copy()
    sample_img.thumbnail((96, 96), Image.Resampling.BILINEAR)
    s_px = list(sample_img.getdata())
    fg_pixels = [p for p in s_px if p[3] > 128] or s_px
    n_fg = max(len(fg_pixels), 1)
    avg_r = int(sum(p[0] for p in fg_pixels) / n_fg)
    avg_g = int(sum(p[1] for p in fg_pixels) / n_fg)
    avg_b = int(sum(p[2] for p in fg_pixels) / n_fg)
    detected_color = f"#{avg_r:02x}{avg_g:02x}{avg_b:02x}"
    brightness = (avg_r * 299 + avg_g * 587 + avg_b * 114) / 1000 / 255.0

    aspect_ratio = albedo_hi.width / max(albedo_hi.height, 1)
    if aspect_ratio > 1.6:
        rec_sil = "baguette"
    elif aspect_ratio < 0.88:
        rec_sil = "cylinder"
    elif 1.05 <= aspect_ratio <= 1.38:
        rec_sil = "crescent"
    elif aspect_ratio > 1.38:
        rec_sil = "trapeze"
    else:
        rec_sil = "origami"

    return {
        "albedo_map": _encode_png_data_uri(albedo_hi),
        "source_preview": source_preview,
        "aspect_ratio": round(aspect_ratio, 4),
        "width": albedo_hi.width,
        "height": albedo_hi.height,
        "bg_removed": bg_removed,
        "depth_strength": depth_strength,
        "recommended_silhouette": rec_sil,
        "detected_palette": {
            "primary_leather": detected_color,
            "accent_hardware": "#D4AF37" if brightness < 0.6 else "#A8A8A8",
            "contrast_edge": "#0A0A0A",
        },
        "specular_roughness": 0.36 if brightness < 0.4 else 0.44,
    }


@router.get("/status")
def get_3d_engine_status():
    """Reports configured true-3D AI providers and active spatial renderer status."""
    has_stability = bool(os.environ.get("STABILITY_API_KEY"))
    has_tripo = bool(os.environ.get("TRIPO_API_KEY"))
    return {
        "status": "online",
        "spatial_3d_ready": True,
        "glb_upload_ready": True,
        "ai_3d_configured": has_stability or has_tripo,
        "providers": {
            "stability_sf3d": has_stability,
            "tripo3d": has_tripo,
        },
    }


@router.post("/upload-glb")
async def upload_glb_model(file: UploadFile = File(...)):
    """Accepts a .glb or .gltf 3D model file and stores it for WebGL GLTFLoader rendering."""
    filename = file.filename or "bag.glb"
    ext = os.path.splitext(filename)[1].lower()
    if ext not in (".glb", ".gltf"):
        raise HTTPException(status_code=400, detail="Only .glb and .gltf 3D model files are supported.")

    os.makedirs(MODELS_DIR, exist_ok=True)
    safe_name = f"gilld-{uuid.uuid4().hex[:10]}{ext}"
    out_path = os.path.join(MODELS_DIR, safe_name)
    raw = await file.read()
    with open(out_path, "wb") as f:
        f.write(raw)

    return {
        "status": "success",
        "filename": safe_name,
        "model_url": f"/api/threed/models/{safe_name}",
        "bytes": len(raw),
    }


@router.get("/models/{filename}")
def serve_glb_model(filename: str):
    """Serves uploaded or AI-generated .glb/.gltf models."""
    safe_base = os.path.basename(filename)
    path = os.path.join(MODELS_DIR, safe_base)
    if not os.path.exists(path):
        raise HTTPException(status_code=404, detail="3D model not found")
    media_type = "model/gltf-binary" if safe_base.lower().endswith(".glb") else "model/gltf+json"
    return FileResponse(path, media_type=media_type, filename=safe_base)


@router.post("/generate-glb")
async def generate_glb_from_image(
    file: Optional[UploadFile] = File(None),
    image_url: Optional[str] = Form(None),
):
    """
    If STABILITY_API_KEY is configured, calls Stability AI Stable Fast 3D to synthesize
    a true 360-degree .glb mesh from the bag photo. Otherwise returns a clean spatial_fallback.
    """
    stability_key = os.environ.get("STABILITY_API_KEY")
    if not stability_key:
        return {
            "status": "spatial_fallback",
            "ai_3d_configured": False,
            "message": "Configure STABILITY_API_KEY for true 360° AI .glb generation, or upload a .glb directly.",
        }

    raw_bytes = None
    if file:
        raw_bytes = await file.read()
    elif image_url:
        try:
            img = _load_image_from_source(image_url).convert("RGBA")
            buf = io.BytesIO()
            img.save(buf, format="PNG")
            raw_bytes = buf.getvalue()
        except Exception as e:
            raise HTTPException(status_code=400, detail=f"Unable to load source image for 3D generation: {e}")

    if not raw_bytes:
        raise HTTPException(status_code=400, detail="Provide an image file or image_url.")

    boundary = f"----GilldBoundary{uuid.uuid4().hex}"
    body = (
        f"--{boundary}\r\n"
        f'Content-Disposition: form-data; name="image"; filename="bag.png"\r\n'
        f"Content-Type: image/png\r\n\r\n"
    ).encode("utf-8") + raw_bytes + f"\r\n--{boundary}--\r\n".encode("utf-8")

    req = urllib.request.Request(
        "https://api.stability.ai/v2beta/3d/stable-fast-3d",
        data=body,
        headers={
            "Authorization": f"Bearer {stability_key}",
            "Content-Type": f"multipart/form-data; boundary={boundary}",
        },
        method="POST",
    )

    try:
        with urllib.request.urlopen(req, timeout=45) as resp:
            glb_bytes = resp.read()
    except Exception as e:
        raise HTTPException(status_code=502, detail=f"Stability 3D API error: {e}")

    os.makedirs(MODELS_DIR, exist_ok=True)
    safe_name = f"gilld-sf3d-{uuid.uuid4().hex[:10]}.glb"
    with open(os.path.join(MODELS_DIR, safe_name), "wb") as f:
        f.write(glb_bytes)

    return {
        "status": "success",
        "provider": "stability_sf3d",
        "model_url": f"/api/threed/models/{safe_name}",
        "bytes": len(glb_bytes),
    }


@router.get("/reconstruct")
def reconstruct_from_url(
    image_url: str = Query(..., description="Product image URL to isolate for Spatial 3D stage"),
    remove_bg: bool = Query(True),
    depth_strength: float = Query(0.55),
):
    """Cached studio matting endpoint for clean 3D Spatial Bag rendering."""
    cache_key = (image_url, remove_bg)
    if cache_key in _RECONSTRUCT_CACHE:
        cached = dict(_RECONSTRUCT_CACHE[cache_key])
        cached["depth_strength"] = depth_strength
        return {"status": "success", "cached": True, "threed_pipeline": cached}

    try:
        img = _load_image_from_source(image_url)
    except Exception as e:
        raise HTTPException(status_code=400, detail=f"Unable to fetch product image for 3D stage: {e}")

    result = reconstruct_image_to_3d(img, remove_bg=remove_bg, depth_strength=depth_strength)
    if len(_RECONSTRUCT_CACHE) > 48:
        _RECONSTRUCT_CACHE.clear()
    _RECONSTRUCT_CACHE[cache_key] = result

    return {"status": "success", "cached": False, "threed_pipeline": result}


@router.post("/process-image")
async def process_image_for_3d(
    file: Optional[UploadFile] = File(None),
    image_url: Optional[str] = Form(None),
    remove_bg: bool = Form(True),
    depth_strength: float = Form(0.55),
    silhouette_hint: Optional[str] = Form("crescent"),
):
    """
    Processes an uploaded 2D bag photo or image URL into a halo-free cutout
    albedo_map for clean Luxury Spatial 3D rendering preserving 100% of the photo look.
    """
    img: Optional[Image.Image] = None
    if file:
        try:
            contents = await file.read()
            img = Image.open(io.BytesIO(contents))
        except Exception as e:
            raise HTTPException(status_code=400, detail=f"Invalid uploaded image: {e}")
    elif image_url:
        try:
            img = _load_image_from_source(image_url)
        except Exception as e:
            raise HTTPException(status_code=400, detail=f"Unable to load image_url: {e}")

    if img is None:
        raise HTTPException(status_code=400, detail="Provide either an image file or image_url.")

    recon = reconstruct_image_to_3d(img, remove_bg=remove_bg, depth_strength=depth_strength)
    if silhouette_hint and not recon.get("recommended_silhouette"):
        recon["recommended_silhouette"] = silhouette_hint

    recon["mode"] = "spatial_3d"
    recon["camera_preset"] = {
        "fov": 36,
        "distance": 4.0,
    }
    recon["lighting_setup"] = "studio_curated_three_point"

    return {"status": "success", "threed_pipeline": recon}


@router.get("/silhouettes")
def get_available_silhouettes():
    """Returns available 3D geometric silhouettes and their craftsmanship specs"""
    return [
        {
            "id": "crescent",
            "name": "The Arcadian Crescent",
            "tagline": "Sculptural continuous curve with integrated shoulder harness",
            "default_roughness": 0.36,
            "ideal_hardware": "Champagne Gold",
            "default_dimensions": {"width": 28.0, "height": 19.5, "depth": 8.0},
        },
        {
            "id": "trapeze",
            "name": "The Obelisk Trapeze",
            "tagline": "Architectural cantilevered tote with rigid base",
            "default_roughness": 0.48,
            "ideal_hardware": "Brushed Palladium",
            "default_dimensions": {"width": 36.0, "height": 27.0, "depth": 14.0},
        },
        {
            "id": "baguette",
            "name": "The Monolith Baguette",
            "tagline": "Ultra-streamlined horizontal flap with concealed magnets",
            "default_roughness": 0.38,
            "ideal_hardware": "Champagne Gold",
            "default_dimensions": {"width": 29.0, "height": 13.0, "depth": 6.5},
        },
        {
            "id": "cylinder",
            "name": "The Cylinder Trunk",
            "tagline": "Rigid poplar-frame barrel silhouette with perimeter lock",
            "default_roughness": 0.42,
            "ideal_hardware": "Champagne Gold",
            "default_dimensions": {"width": 22.0, "height": 15.0, "depth": 15.0},
        },
        {
            "id": "origami",
            "name": "The Origami Envelope",
            "tagline": "Faceted seamless geometric fold with bevelled edges",
            "default_roughness": 0.30,
            "ideal_hardware": "Brushed Palladium",
            "default_dimensions": {"width": 27.0, "height": 16.0, "depth": 4.5},
        },
    ]
