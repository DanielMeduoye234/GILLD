from fastapi import APIRouter, HTTPException
from typing import Dict, Any
from ..database import get_all_products, get_seller_submissions, get_orders, update_product

router = APIRouter(prefix="/admin", tags=["admin"])

@router.get("/metrics")
def get_admin_metrics() -> Dict[str, Any]:
    products = get_all_products()
    submissions = get_seller_submissions()
    orders = get_orders()
    
    total_value = sum(p.get("price", 0) for p in products if p.get("status") == "available")
    threed_count = sum(1 for p in products if p.get("threed_config", {}).get("silhouette"))
    total_views = sum(p.get("views_count", 0) for p in products)
    total_revenue = sum(float(o.get("total_amount", 0) or 0) for o in orders)
    
    return {
        "total_products": len(products),
        "active_listings": sum(1 for p in products if p.get("status") == "available"),
        "total_inventory_value": total_value,
        "threed_showcases_active": threed_count,
        "seller_submissions": len(submissions),
        "orders_count": len(orders),
        "total_revenue": total_revenue,
        "total_curation_views": total_views,
        "currency": "USD"
    }

@router.post("/toggle-status/{product_id}")
def toggle_status(product_id: str, new_status: str):
    allowed = ["available", "reserved", "sold", "draft"]
    if new_status not in allowed:
        raise HTTPException(status_code=400, detail=f"Status must be one of {allowed}")
    
    updated = update_product(product_id, {"status": new_status})
    if not updated:
        raise HTTPException(status_code=404, detail="Product not found")
    return {"status": "success", "product_id": product_id, "new_status": new_status}

@router.post("/toggle-featured/{product_id}")
def toggle_featured(product_id: str):
    products = get_all_products()
    current = None
    for p in products:
        if p["id"] == product_id:
            current = p.get("featured", False)
            break
    if current is None:
        raise HTTPException(status_code=404, detail="Product not found")
        
    updated = update_product(product_id, {"featured": not current})
    return {"status": "success", "product_id": product_id, "featured": not current}

@router.get("/submissions")
def list_submissions():
    return get_seller_submissions()
