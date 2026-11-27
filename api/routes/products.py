from fastapi import APIRouter, HTTPException, Query
from typing import List, Optional
import uuid
from ..models import Product, ProductCreate, ProductUpdate, ThreeDConfig, BagMaterial
from ..database import get_all_products, get_product_by_id, add_product, update_product, delete_product

router = APIRouter(prefix="/products", tags=["products"])

@router.get("", response_model=List[Product])
def list_products(
    category: Optional[str] = None,
    condition: Optional[str] = None,
    silhouette: Optional[str] = None,
    featured: Optional[bool] = None,
    min_price: Optional[float] = None,
    max_price: Optional[float] = None,
    search: Optional[str] = None
):
    products = get_all_products()
    results = []
    
    for p in products:
        if category and p.get("category", "").lower() != category.lower():
            continue
        if condition and p.get("condition", "").lower() != condition.lower():
            continue
        if silhouette:
            cfg = p.get("threed_config", {})
            if cfg.get("silhouette", "").lower() != silhouette.lower():
                continue
        if featured is not None and p.get("featured") != featured:
            continue
        if min_price is not None and p.get("price", 0) < min_price:
            continue
        if max_price is not None and p.get("price", 0) > max_price:
            continue
        if search:
            q = search.lower()
            text = f"{p.get('title','')} {p.get('subtitle','')} {p.get('description','')} {p.get('brand','')}".lower()
            if q not in text:
                continue
        results.append(p)
    return results

@router.get("/{product_id}", response_model=Product)
def get_product(product_id: str):
    p = get_product_by_id(product_id)
    if not p:
        raise HTTPException(status_code=404, detail="Product not found in GILLD archives")
    return p

@router.post("", response_model=Product, status_code=201)
def create_product(payload: ProductCreate):
    new_id = f"gilld-{uuid.uuid4().hex[:8]}"
    
    # Configure 3D setup
    resolved_model_type = "glb" if payload.model_url else (payload.model_type or "spatial_3d")
    threed_cfg = {
        "silhouette": payload.silhouette,
        "model_type": resolved_model_type,
        "model_url": payload.model_url,
        "rotation_speed": 0.007,
        "camera_distance": 4.0,
        "base_color": payload.base_color,
        "hardware": payload.hardware,
        "leather_texture": "box_calf",
        "depth_strength": payload.depth_strength,
        "remove_bg": payload.remove_bg,
        "dimensions_cm": {"width": 28.0, "height": 20.0, "depth": 9.0}
    }
    
    new_item = {
        "id": new_id,
        "title": payload.title,
        "subtitle": payload.subtitle,
        "brand": payload.brand,
        "price": payload.price,
        "currency": "USD",
        "category": payload.category,
        "condition": payload.condition,
        "status": payload.status,
        "description": payload.description,
        "craftsmanship_notes": payload.craftsmanship_notes,
        "origin": payload.origin,
        "image_url": payload.image_url or "/assets/images/bags/arcadian-crescent.png",
        "gallery": [payload.image_url] if payload.image_url else ["/assets/images/bags/arcadian-crescent.png"],
        "materials": [
            {"name": "Custom Finish", "color_hex": payload.base_color, "finish": "Hand-Dyed Box Calf", "roughness": 0.38, "metalness": 0.04}
        ],
        "threed_config": threed_cfg,
        "seller_name": "GILLD Atelier",
        "seller_type": "Curator",
        "featured": payload.featured,
        "views_count": 1,
        "created_at": "2026-11-27"
    }
    
    add_product(new_item)
    return new_item

@router.put("/{product_id}", response_model=Product)
def update_product_endpoint(product_id: str, payload: ProductUpdate):
    updates = payload.dict(exclude_unset=True)
    updated = update_product(product_id, updates)
    if not updated:
        raise HTTPException(status_code=404, detail="Product not found")
    return updated

@router.delete("/{product_id}")
def delete_product_endpoint(product_id: str):
    success = delete_product(product_id)
    if not success:
        raise HTTPException(status_code=404, detail="Product not found")
    return {"status": "success", "message": f"Product {product_id} removed from GILLD catalogue"}
