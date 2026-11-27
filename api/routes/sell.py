from fastapi import APIRouter
import uuid
from datetime import datetime
from ..models import SellerSubmission
from ..database import add_seller_submission

router = APIRouter(prefix="/sell", tags=["sell"])

@router.post("/submit")
def submit_bag_for_consignment(payload: SellerSubmission):
    submission_id = f"consign-{uuid.uuid4().hex[:8]}"
    record = payload.dict()
    record["id"] = submission_id
    record["status"] = "under_curator_review"
    record["submitted_at"] = datetime.now().strftime("%Y-%m-%d %H:%M")
    record["threed_preview_ready"] = True
    
    add_seller_submission(record)
    return {
        "status": "success",
        "message": "Your bag has been entered into the GILLD appraisal catalog. Our Florentine curators review within 24 hours.",
        "submission_id": submission_id,
        "consignment": record
    }
