import json
import os
from typing import List, Optional, Dict, Any, Tuple
from .models import Product, BagMaterial, ThreeDConfig
from .supabase_client import rest_request

DATA_DIR = "/tmp/gilld_data" if os.environ.get("VERCEL") else os.path.join(os.path.dirname(__file__), "data")
DB_FILE = os.path.join(DATA_DIR, "products.json")
SELLERS_FILE = os.path.join(DATA_DIR, "submissions.json")
ORDERS_FILE = os.path.join(DATA_DIR, "orders.json")

INITIAL_PRODUCTS = [
    {
        "id": "gilld-arcadian-crescent",
        "title": "The Arcadian Crescent",
        "subtitle": "Edition No. 01 — Sculptural Saddle Silhouette",
        "brand": "GILLD",
        "price": 1450.0,
        "currency": "USD",
        "category": "Shoulder",
        "condition": "Pristine Atelier",
        "status": "available",
        "description": "Constructed from a single continuous swathe of French box calf leather, The Arcadian Crescent drapes with fluid architectural poise. The sculptural curved underbelly flows seamlessly into an integrated shoulder strap anchored by hand-cast gilded hardware.",
        "craftsmanship_notes": "Saddle-stitched by hand over 18 hours in our Florence workshop. Edges bevelled and hand-stained with seven coats of matte lacquer. Gilded solid brass buckle clasp.",
        "origin": "Atelier Florence, Italy",
        "image_url": "/assets/images/bags/arcadian-crescent.png",
        "gallery": [
            "/assets/images/bags/arcadian-crescent.png",
            "/assets/images/bags/obelisk-trapeze.png"
        ],
        "materials": [
            {"name": "Obsidian Noir", "color_hex": "#141312", "finish": "Box Calfskin", "roughness": 0.35, "metalness": 0.04},
            {"name": "Cognac Heritage", "color_hex": "#7A4325", "finish": "Vegetable Tanned", "roughness": 0.45, "metalness": 0.03},
            {"name": "Chalk Ivory", "color_hex": "#EBE7DF", "finish": "Smooth Calfskin", "roughness": 0.4, "metalness": 0.04}
        ],
        "threed_config": {
            "silhouette": "crescent",
            "model_type": "spatial_3d",
            "depth_strength": 0.55,
            "remove_bg": True,
            "model_url": None,
            "rotation_speed": 0.007,
            "camera_distance": 4.0,
            "base_color": "#141312",
            "hardware": "Champagne Gold",
            "leather_texture": "box_calf",
            "dimensions_cm": {"width": 28.0, "height": 19.5, "depth": 8.0}
        },
        "seller_name": "GILLD Archive",
        "seller_type": "Curator",
        "featured": True,
        "views_count": 384,
        "created_at": "2026-11-20"
    },
    {
        "id": "gilld-obelisk-trapeze",
        "title": "The Obelisk Trapeze Tote",
        "subtitle": "Edition No. 02 — Architectural Structured Carrier",
        "brand": "GILLD",
        "price": 2180.0,
        "currency": "USD",
        "category": "Tote",
        "condition": "Pristine Atelier",
        "status": "available",
        "description": "Defined by sharp, cantilevered side wings and an ultra-rigid base, the Obelisk Trapeze Tote balances high-structure geometry with soft, tactile tumbled bullcalf leather.",
        "craftsmanship_notes": "Internal reinforced micro-frame maintains structural rigidity without excess weight. Features dual rolled handles and four concealed protective palladium base studs.",
        "origin": "Atelier Scandicci, Italy",
        "image_url": "/assets/images/bags/obelisk-trapeze.png",
        "gallery": [
            "/assets/images/bags/obelisk-trapeze.png"
        ],
        "materials": [
            {"name": "Cognac Heritage", "color_hex": "#7A4325", "finish": "Tumbled Bullcalf", "roughness": 0.5, "metalness": 0.02},
            {"name": "Obsidian Noir", "color_hex": "#141312", "finish": "Box Calfskin", "roughness": 0.35, "metalness": 0.04}
        ],
        "threed_config": {
            "silhouette": "trapeze",
            "model_type": "spatial_3d",
            "depth_strength": 0.55,
            "remove_bg": True,
            "model_url": None,
            "rotation_speed": 0.005,
            "camera_distance": 4.5,
            "base_color": "#7A4325",
            "hardware": "Brushed Palladium",
            "leather_texture": "grain",
            "dimensions_cm": {"width": 36.0, "height": 27.0, "depth": 14.0}
        },
        "seller_name": "GILLD Archive",
        "seller_type": "Curator",
        "featured": True,
        "views_count": 298,
        "created_at": "2026-11-21"
    },
    {
        "id": "gilld-monolith-baguette",
        "title": "The Monolith Baguette",
        "subtitle": "Edition No. 03 — Elongated Horizontal Flap",
        "brand": "GILLD",
        "price": 1250.0,
        "currency": "USD",
        "category": "Crossbody",
        "condition": "Pristine Atelier",
        "status": "available",
        "description": "An uncompromising linear silhouette crafted for modern dusk-to-dawn utility. The flap sits flush with the casing, held tight by dual neodymium magnetic catches encased beneath the leather lining.",
        "craftsmanship_notes": "Single-needle seam construction. Includes an interchangeable micro-link curb chain and an adjustable slim leather shoulder strap.",
        "origin": "Atelier Paris, France",
        "image_url": "/assets/images/bags/monolith-baguette.png",
        "gallery": [
            "/assets/images/bags/monolith-baguette.png"
        ],
        "materials": [
            {"name": "Forest Olive", "color_hex": "#253328", "finish": "Satin Calfskin", "roughness": 0.38, "metalness": 0.05},
            {"name": "Obsidian Noir", "color_hex": "#141312", "finish": "Box Calfskin", "roughness": 0.35, "metalness": 0.04}
        ],
        "threed_config": {
            "silhouette": "baguette",
            "model_type": "spatial_3d",
            "depth_strength": 0.55,
            "remove_bg": True,
            "model_url": None,
            "rotation_speed": 0.008,
            "camera_distance": 3.8,
            "base_color": "#253328",
            "hardware": "Champagne Gold",
            "leather_texture": "box_calf",
            "dimensions_cm": {"width": 29.0, "height": 13.0, "depth": 6.5}
        },
        "seller_name": "GILLD Archive",
        "seller_type": "Curator",
        "featured": True,
        "views_count": 412,
        "created_at": "2026-11-22"
    },
    {
        "id": "gilld-cylinder-trunk",
        "title": "The Cylinder Trunk",
        "subtitle": "Edition No. 04 — Rigid Cylindrical Case",
        "brand": "GILLD",
        "price": 1690.0,
        "currency": "USD",
        "category": "Crossbody",
        "condition": "Pristine Atelier",
        "status": "available",
        "description": "Inspired by 19th-century Parisian hatboxes and equestrian kit bags, The Cylinder Trunk reimagines cylindrical symmetry with contemporary restraint.",
        "craftsmanship_notes": "Hard-formed steamed poplar wood frame wrapped in ultra-supple calf leather. Push-lock clasp with hand-engraved serial inscription.",
        "origin": "Atelier Florence, Italy",
        "image_url": "/assets/images/bags/cylinder-trunk.png",
        "gallery": [
            "/assets/images/bags/cylinder-trunk.png"
        ],
        "materials": [
            {"name": "Chalk Ivory", "color_hex": "#EBE7DF", "finish": "Matte Calf", "roughness": 0.42, "metalness": 0.03},
            {"name": "Oxblood Noir", "color_hex": "#3E171E", "finish": "Polished Shell", "roughness": 0.28, "metalness": 0.06}
        ],
        "threed_config": {
            "silhouette": "cylinder",
            "model_type": "spatial_3d",
            "depth_strength": 0.55,
            "remove_bg": False,
            "model_url": None,
            "rotation_speed": 0.007,
            "camera_distance": 4.1,
            "base_color": "#EBE7DF",
            "hardware": "Champagne Gold",
            "leather_texture": "box_calf",
            "dimensions_cm": {"width": 22.0, "height": 15.0, "depth": 15.0}
        },
        "seller_name": "Atelier Private Sale",
        "seller_type": "Private Collector",
        "featured": False,
        "views_count": 215,
        "created_at": "2026-11-23"
    },
    {
        "id": "gilld-origami-clutch",
        "title": "The Origami Envelope",
        "subtitle": "Edition No. 05 — Faceted Geometric Fold",
        "brand": "GILLD",
        "price": 980.0,
        "currency": "USD",
        "category": "Clutch",
        "condition": "Pristine Atelier",
        "status": "available",
        "description": "Constructed without external stitching on the body; triangular facets fold mathematically over one another to form an origami-inspired pouch with striking bevelled light catchers.",
        "craftsmanship_notes": "French bridle leather with natural burnished edges. Magnetic under-lip closure and hand-buffed surface finish.",
        "origin": "Atelier Lyon, France",
        "image_url": "/assets/images/bags/origami-envelope.png",
        "gallery": [
            "/assets/images/bags/origami-envelope.png"
        ],
        "materials": [
            {"name": "Oxblood Noir", "color_hex": "#3E171E", "finish": "Bridle Leather", "roughness": 0.3, "metalness": 0.05},
            {"name": "Obsidian Noir", "color_hex": "#141312", "finish": "Box Calfskin", "roughness": 0.35, "metalness": 0.04}
        ],
        "threed_config": {
            "silhouette": "origami",
            "model_type": "spatial_3d",
            "depth_strength": 0.55,
            "remove_bg": True,
            "model_url": None,
            "rotation_speed": 0.009,
            "camera_distance": 3.6,
            "base_color": "#3E171E",
            "hardware": "Brushed Palladium",
            "leather_texture": "saffiano",
            "dimensions_cm": {"width": 27.0, "height": 16.0, "depth": 4.5}
        },
        "seller_name": "Madame V. Chen",
        "seller_type": "Consignor",
        "featured": False,
        "views_count": 189,
        "created_at": "2026-11-24"
    }
]

def ensure_data_files():
    try:
        os.makedirs(DATA_DIR, exist_ok=True)
        if not os.path.exists(DB_FILE):
            with open(DB_FILE, "w", encoding="utf-8") as f:
                json.dump(INITIAL_PRODUCTS, f, indent=2)
        if not os.path.exists(SELLERS_FILE):
            with open(SELLERS_FILE, "w", encoding="utf-8") as f:
                json.dump([], f, indent=2)
        if not os.path.exists(ORDERS_FILE):
            with open(ORDERS_FILE, "w", encoding="utf-8") as f:
                json.dump([], f, indent=2)
    except OSError:
        pass


def _normalize_products(products: List[Dict[str, Any]]) -> Tuple[List[Dict[str, Any]], bool]:
    changed = False
    for p in products:
        cfg = p.setdefault("threed_config", {})
        if "depth_strength" not in cfg:
            cfg["depth_strength"] = 0.55
            changed = True
        if "remove_bg" not in cfg:
            cfg["remove_bg"] = True
            changed = True
        if cfg.get("model_type") in ("procedural", "image_3d", None):
            cfg["model_type"] = "spatial_3d"
            changed = True
    return products, changed


def get_all_products() -> List[Dict[str, Any]]:
    # Primary: Supabase PostgreSQL via REST
    st, data = rest_request("GET", "products", "select=*&order=created_at.desc")
    if st == 200 and isinstance(data, list):
        if len(data) == 0:
            # Auto-seed INITIAL_PRODUCTS into Supabase products table
            rest_request(
                "POST",
                "products",
                payload=INITIAL_PRODUCTS,
                prefer="resolution=merge-duplicates,return=representation",
            )
            return INITIAL_PRODUCTS
        normalized, _ = _normalize_products(data)
        return normalized

    # Fallback: Local JSON repository
    ensure_data_files()
    try:
        with open(DB_FILE, "r", encoding="utf-8") as f:
            products = json.load(f)
        products, changed = _normalize_products(products)
        if changed:
            save_products(products)
        return products
    except Exception:
        return INITIAL_PRODUCTS


def get_product_by_id(product_id: str) -> Optional[Dict[str, Any]]:
    st, data = rest_request("GET", "products", f"id=eq.{product_id}&select=*")
    if st == 200 and isinstance(data, list) and len(data) > 0:
        return data[0]
    products = get_all_products()
    for p in products:
        if p["id"] == product_id:
            return p
    return None


def save_products(products: List[Dict[str, Any]]):
    ensure_data_files()
    try:
        with open(DB_FILE, "w", encoding="utf-8") as f:
            json.dump(products, f, indent=2)
    except OSError:
        pass


def add_product(product_data: Dict[str, Any]) -> Dict[str, Any]:
    rest_request("POST", "products", payload=product_data, prefer="return=representation")
    ensure_data_files()
    try:
        with open(DB_FILE, "r", encoding="utf-8") as f:
            products = json.load(f)
    except Exception:
        products = list(INITIAL_PRODUCTS)
    products.insert(0, product_data)
    save_products(products)
    return product_data


def update_product(product_id: str, updates: Dict[str, Any]) -> Optional[Dict[str, Any]]:
    clean_updates = {k: v for k, v in updates.items() if v is not None}
    st, data = rest_request(
        "PATCH",
        "products",
        f"id=eq.{product_id}",
        payload=clean_updates,
        prefer="return=representation",
    )
    ensure_data_files()
    try:
        with open(DB_FILE, "r", encoding="utf-8") as f:
            products = json.load(f)
    except Exception:
        products = list(INITIAL_PRODUCTS)
    updated_local = None
    for i, p in enumerate(products):
        if p["id"] == product_id:
            p.update(clean_updates)
            products[i] = p
            save_products(products)
            updated_local = p
            break

    if st in (200, 201) and isinstance(data, list) and len(data) > 0:
        return data[0]
    return updated_local


def delete_product(product_id: str) -> bool:
    st, _ = rest_request("DELETE", "products", f"id=eq.{product_id}")
    ensure_data_files()
    try:
        with open(DB_FILE, "r", encoding="utf-8") as f:
            products = json.load(f)
    except Exception:
        products = list(INITIAL_PRODUCTS)
    filtered = [p for p in products if p["id"] != product_id]
    deleted_local = len(filtered) != len(products)
    if deleted_local:
        save_products(filtered)
    return (st in (200, 204)) or deleted_local


def add_seller_submission(submission: Dict[str, Any]) -> Dict[str, Any]:
    rest_request("POST", "seller_submissions", payload=submission, prefer="return=representation")
    ensure_data_files()
    try:
        with open(SELLERS_FILE, "r", encoding="utf-8") as f:
            submissions = json.load(f)
    except Exception:
        submissions = []

    submissions.insert(0, submission)
    try:
        with open(SELLERS_FILE, "w", encoding="utf-8") as f:
            json.dump(submissions, f, indent=2)
    except OSError:
        pass
    return submission


def get_seller_submissions() -> List[Dict[str, Any]]:
    st, data = rest_request("GET", "seller_submissions", "select=*&order=submitted_at.desc")
    if st == 200 and isinstance(data, list):
        return data
    ensure_data_files()
    try:
        with open(SELLERS_FILE, "r", encoding="utf-8") as f:
            return json.load(f)
    except Exception:
        return []


def add_order(order_data: Dict[str, Any]) -> Dict[str, Any]:
    st, data = rest_request("POST", "orders", payload=order_data, prefer="return=representation")
    ensure_data_files()
    try:
        with open(ORDERS_FILE, "r", encoding="utf-8") as f:
            orders = json.load(f)
    except Exception:
        orders = []

    orders.insert(0, order_data)
    try:
        with open(ORDERS_FILE, "w", encoding="utf-8") as f:
            json.dump(orders, f, indent=2)
    except OSError:
        pass

    if st in (200, 201) and isinstance(data, list) and len(data) > 0:
        return data[0]
    return order_data


def get_orders() -> List[Dict[str, Any]]:
    st, data = rest_request("GET", "orders", "select=*&order=created_at.desc")
    if st == 200 and isinstance(data, list):
        return data
    ensure_data_files()
    try:
        with open(ORDERS_FILE, "r", encoding="utf-8") as f:
            return json.load(f)
    except Exception:
        return []
