from fastapi import APIRouter
import uuid
from datetime import datetime, timezone
from ..models import OrderCreate
from ..database import add_order, get_orders

router = APIRouter(prefix="/orders", tags=["orders"])


@router.post("", status_code=201)
def create_order(payload: OrderCreate):
    order_id = f"GILLD-ORD-{uuid.uuid4().hex[:8].upper()}"
    record = {
        "id": order_id,
        "tx_ref": payload.tx_ref,
        "flw_transaction_id": payload.flw_transaction_id or "",
        "user_id": payload.user_id,
        "customer_name": payload.customer_name,
        "customer_email": payload.customer_email,
        "customer_phone": payload.customer_phone or "",
        "shipping_address": payload.shipping_address,
        "city": payload.city,
        "country": payload.country,
        "currency": payload.currency,
        "total_amount": payload.total_amount,
        "payment_status": payload.payment_status,
        "payment_provider": payload.payment_provider,
        "items": [item.dict() for item in payload.items],
        "created_at": datetime.now(timezone.utc).isoformat(),
    }
    saved = add_order(record)
    return {
        "status": "success",
        "order_id": order_id,
        "order": saved,
    }


@router.get("")
def list_orders():
    return get_orders()
