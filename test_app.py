import asyncio
import os
import re
import time
import base64
import io
from PIL import Image, ImageDraw
from run_dev import app
from api.database import get_all_products, get_seller_submissions, get_orders
from api.models import OrderCreate, OrderItem
from api.routes.threed import get_available_silhouettes, reconstruct_image_to_3d, get_3d_engine_status
from api.routes.admin import get_admin_metrics
from api.routes.keepalive import keepalive_ping
from api.routes.orders import create_order
from api.supabase_client import get_public_config

def run_tests():
    print("Testing GILLD Atelier Fullstack System...")
    
    # 1. Test database & initial products
    products = get_all_products()
    assert len(products) >= 5, f"Expected at least 5 products, got {len(products)}"
    for p in products:
        assert p.get("threed_config", {}).get("model_type") in ("spatial_3d", "glb"), f"Unexpected model_type on {p['id']}"
        assert p.get("image_url", "").startswith("/assets/images/bags/"), f"Expected local studio image on {p['id']}"
    print(f"[PASS] Products DB: Retrieved {len(products)} luxury bag listings (all studio spatial_3d)")

    # 2. Verify all 5 studio bag PNGs exist in public/assets/images/bags/
    bags_dir = os.path.join(os.path.dirname(__file__), "public", "assets", "images", "bags")
    expected_bags = [
        "arcadian-crescent.png",
        "obelisk-trapeze.png",
        "monolith-baguette.png",
        "cylinder-trunk.png",
        "origami-envelope.png",
    ]
    for bag_file in expected_bags:
        full_path = os.path.join(bags_dir, bag_file)
        assert os.path.exists(full_path), f"Studio bag asset missing: {full_path}"
    print(f"[PASS] Studio Bag Assets: All 5 PNG studio photos verified")

    # 3. Test Studio Matting on real studio bag + synthetic busy backdrop safety
    studio_bag = Image.open(os.path.join(bags_dir, "obelisk-trapeze.png"))
    t0 = time.perf_counter()
    recon = reconstruct_image_to_3d(studio_bag, remove_bg=True)
    elapsed = time.perf_counter() - t0
    assert recon["albedo_map"].startswith("data:image/png;base64,")
    assert recon["bg_removed"] is True, "Expected uniform studio background to be isolated cleanly"
    assert elapsed < 2.0, f"Reconstruction took too long: {elapsed:.3f}s"
    alb_bytes = base64.b64decode(recon["albedo_map"].split(",", 1)[1])
    alb_img = Image.open(io.BytesIO(alb_bytes)).convert("RGBA")
    assert alb_img.getpixel((0, 0))[3] < 40, "Corner pixel should be transparent after studio cutout"
    assert alb_img.getpixel((alb_img.width // 2, alb_img.height // 2))[3] > 200, "Bag center should be opaque"
    print(f"[PASS] Studio Matting (obelisk-trapeze.png): halo-free cutout in {elapsed*1000:.1f}ms")

    # Busy lifestyle check: should NOT carve jagged holes
    busy = Image.new("RGB", (200, 200), (20, 20, 20))
    bdraw = ImageDraw.Draw(busy)
    bdraw.rectangle([0, 0, 200, 90], fill=(220, 210, 195))
    bdraw.rectangle([40, 40, 160, 160], fill=(120, 70, 40))
    busy_recon = reconstruct_image_to_3d(busy, remove_bg=True)
    assert busy_recon["bg_removed"] is False, "Complex lifestyle scene should be preserved intact"
    print("[PASS] Lifestyle Fallback Check: busy background preserved cleanly without artifacts")

    # 4. Check /api/threed/status
    st = get_3d_engine_status()
    assert st["status"] == "online" and st["spatial_3d_ready"] is True
    print("[PASS] 3D Engine Status:", st)

    # 2. Check 3D Silhouettes
    silhouettes = get_available_silhouettes()
    assert len(silhouettes) == 5
    print(f"[PASS] 3D Silhouettes: {len(silhouettes)} silhouettes verified ({', '.join(s['id'] for s in silhouettes)})")

    # 3. Check Admin metrics
    metrics = get_admin_metrics()
    assert metrics["total_products"] >= 5
    assert metrics["total_inventory_value"] > 0
    print("[PASS] Admin Metrics:", metrics)

    # 6. Check HTML templates exist, contain GILLD branding, and have zero raw alert()/confirm()
    public_dir = os.path.join(os.path.dirname(__file__), "public")
    pages = [
        "index.html",
        "catalog/index.html",
        "product/index.html",
        "sell/index.html",
        "checkout/index.html",
        "admin/index.html",
        "admin/create/index.html"
    ]
    for page in pages:
        path = os.path.join(public_dir, page)
        assert os.path.exists(path), f"File {page} missing!"
        with open(path, "r", encoding="utf-8") as f:
            content = f.read()
            assert "GILLD" in content, f"GILLD brand missing in {page}"
            assert not re.search(r'(?<!\.)\b(alert|confirm)\s*\(', content), f"Raw alert()/confirm() found in {page}"
        print(f"[PASS] Template verified (zero raw alert/confirm): {page}")

    # 7. Check JS 3D Engines, Notification, Auth & Mobile Nav assets exist
    js_assets = [
        "assets/js/three-bag-generator.js",
        "assets/js/three-flow.js",
        "assets/js/three-viewer.js",
        "assets/js/image-to-3d.js",
        "assets/js/gilld-notify.js",
        "assets/js/gilld-auth.js",
        "assets/js/gilld-nav.js"
    ]
    for asset in js_assets:
        path = os.path.join(public_dir, asset)
        assert os.path.exists(path), f"Asset {asset} missing!"
        print(f"[PASS] Frontend Asset verified: {asset}")

    # 7b. Verify Mobile 2-Column Grids & Hamburger Navigation across Storefront & Admin
    frontend_dir = os.path.join(os.path.dirname(__file__), "frontend")
    two_col_files = [
        os.path.join(public_dir, "index.html"),
        os.path.join(public_dir, "catalog/index.html"),
        os.path.join(frontend_dir, "resources/views/pages/home.blade.php"),
        os.path.join(frontend_dir, "resources/views/pages/catalog.blade.php")
    ]
    for tf in two_col_files:
        with open(tf, "r", encoding="utf-8") as f:
            assert "grid-cols-2" in f.read(), f"Missing mobile 2-column grid (grid-cols-2) in {tf}"
    print("[PASS] Mobile 2-column product grids verified across Storefront & Blade views")

    nav_files = [
        os.path.join(public_dir, "index.html"),
        os.path.join(public_dir, "catalog/index.html"),
        os.path.join(public_dir, "product/index.html"),
        os.path.join(public_dir, "sell/index.html"),
        os.path.join(public_dir, "checkout/index.html"),
        os.path.join(frontend_dir, "resources/views/layouts/app.blade.php")
    ]
    for nf in nav_files:
        with open(nf, "r", encoding="utf-8") as f:
            txt = f.read()
            assert "gilld-nav.js" in txt and "GilldNav.toggle()" in txt, f"Missing mobile hamburger nav in {nf}"
    print("[PASS] Mobile Storefront header & hamburger drawer verified across all views")

    admin_nav_files = [
        os.path.join(public_dir, "admin/index.html"),
        os.path.join(public_dir, "admin/create/index.html"),
        os.path.join(frontend_dir, "resources/views/layouts/admin.blade.php")
    ]
    for af in admin_nav_files:
        with open(af, "r", encoding="utf-8") as f:
            assert "toggleAdminSidebar()" in f.read(), f"Missing admin mobile sidebar toggle in {af}"
    print("[PASS] Admin mobile sidebar drawer & toggle verified across all views")

    # 7c. Verify Admin links are hidden from public Storefront views
    storefront_files = [
        os.path.join(public_dir, "index.html"),
        os.path.join(public_dir, "catalog/index.html"),
        os.path.join(public_dir, "product/index.html"),
        os.path.join(public_dir, "sell/index.html"),
        os.path.join(public_dir, "checkout/index.html"),
        os.path.join(public_dir, "assets/js/gilld-nav.js"),
        os.path.join(frontend_dir, "resources/views/layouts/app.blade.php"),
        os.path.join(frontend_dir, "resources/views/pages/home.blade.php"),
        os.path.join(frontend_dir, "resources/views/pages/catalog.blade.php"),
        os.path.join(frontend_dir, "resources/views/pages/product.blade.php"),
        os.path.join(frontend_dir, "resources/views/pages/sell.blade.php"),
        os.path.join(frontend_dir, "resources/views/pages/checkout.blade.php"),
    ]
    for sf in storefront_files:
        with open(sf, "r", encoding="utf-8") as f:
            stxt = f.read()
            assert 'href="/admin"' not in stxt, f"Visible /admin link found in storefront file {sf}"
            assert "Admin Portal" not in stxt, f"Visible Admin Portal label found in storefront file {sf}"
            assert "Atelier Admin" not in stxt, f"Visible Atelier Admin label found in storefront file {sf}"
    print("[PASS] Admin portal links removed from all public Storefront views")

    # 8. Check Supabase Config, Keep-Alive Heartbeat, Orders & Workflow
    root_dir = os.path.dirname(__file__)
    for req_file in [".env", ".env.example", ".gitignore", "supabase/schema.sql", ".github/workflows/supabase-keepalive.yml"]:
        assert os.path.exists(os.path.join(root_dir, req_file)), f"Missing required file: {req_file}"
    print("[PASS] Supabase & Keep-Alive infra files verified")

    pub_cfg = get_public_config()
    assert pub_cfg["supabase_url"].startswith("https://")
    assert len(pub_cfg["supabase_anon_key"]) > 20
    assert pub_cfg["flutterwave_public_key"].startswith("FLWPUBK_TEST")
    assert "service_role" not in str(pub_cfg), "Service role key must NEVER be exposed in public config!"
    print("[PASS] Public Config verified (no service_role leak):", pub_cfg["flutterwave_public_key"])

    ka = keepalive_ping(source="test_suite")
    assert ka["supabase_auth_status"] == 200 and ka["status"] == "alive", f"Supabase keepalive failed: {ka}"
    print(f"[PASS] Supabase Keep-Alive Ping: auth={ka['supabase_auth_status']}, db={ka['supabase_db_status']} ({ka['db_mode']})")

    test_ord = OrderCreate(
        tx_ref="TEST-TX-001",
        flw_transaction_id="FLW-TEST-001",
        customer_name="Test Verification",
        customer_email="verify@maison-gilld.com",
        customer_phone="+12125550198",
        shipping_address="42 Mercer Street",
        city="New York",
        country="United States",
        currency="USD",
        total_amount=1450.0,
        items=[OrderItem(id="gilld-arcadian-crescent", title="The Arcadian Crescent", price=1450.0, quantity=1)]
    )
    ord_res = create_order(test_ord)
    assert ord_res["status"] == "success" and ord_res["order_id"].startswith("GILLD-ORD-")
    print("[PASS] Order Creation verified:", ord_res["order_id"])

    # 6. Check Laravel project structure
    frontend_dir = os.path.join(os.path.dirname(__file__), "frontend")
    laravel_files = [
        "composer.json",
        "artisan",
        ".env.example",
        "app/Http/Controllers/ProductController.php",
        "app/Http/Controllers/AdminController.php",
        "app/Http/Controllers/SellerController.php",
        "app/Http/Controllers/ThreeDController.php",
        "routes/web.php",
        "resources/views/layouts/app.blade.php",
        "resources/views/layouts/admin.blade.php",
        "resources/views/pages/home.blade.php",
        "resources/views/pages/catalog.blade.php",
        "resources/views/pages/product.blade.php",
        "resources/views/pages/sell.blade.php",
        "resources/views/pages/checkout.blade.php",
        "resources/views/pages/admin/index.blade.php",
        "resources/views/pages/admin/create.blade.php"
    ]
    for lf in laravel_files:
        path = os.path.join(frontend_dir, lf)
        assert os.path.exists(path), f"Laravel file {lf} missing!"
        if lf.endswith(".blade.php"):
            with open(path, "r", encoding="utf-8") as f:
                btxt = f.read()
                assert not re.search(r'(?<!\.)\b(alert|confirm)\s*\(', btxt), f"Raw alert()/confirm() found in {lf}"
        print(f"[PASS] Laravel Architecture verified: {lf}")

    # 7. Check Vercel configuration
    vercel_path = os.path.join(os.path.dirname(__file__), "vercel.json")
    assert os.path.exists(vercel_path), "vercel.json missing"
    print("[PASS] Vercel Serverless Config: vercel.json verified")

    print("\n" + "="*50)
    print(" ALL CHECKS PASSED: GILLD FULLSTACK ATELIER READY")
    print("="*50)

if __name__ == "__main__":
    run_tests()
