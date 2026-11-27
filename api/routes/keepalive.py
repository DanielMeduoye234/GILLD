from fastapi import APIRouter, Query
from datetime import datetime, timezone
from ..supabase_client import auth_health, rest_request

router = APIRouter(tags=["keepalive"])


@router.get("/keepalive")
def keepalive_ping(source: str = Query("manual", description="Ping initiator")):
    """
    Keeps the Supabase project awake 24/7 by hitting both GoTrue (/auth/v1/health)
    and PostgreSQL REST (/rest/v1/keep_alive_pings or /rest/v1/ fallback).
    """
    now_iso = datetime.now(timezone.utc).isoformat()
    auth_status, auth_body = auth_health()

    # Check current ping_count if keep_alive_pings table exists
    rest_status, existing = rest_request("GET", "keep_alive_pings", "id=eq.1&select=ping_count")
    db_mode = "keep_alive_pings_table"
    ping_count = 1

    if rest_status == 200 and isinstance(existing, list):
        if len(existing) > 0:
            ping_count = int(existing[0].get("ping_count") or 0) + 1
        up_status, _ = rest_request(
            "POST",
            "keep_alive_pings",
            payload={"id": 1, "last_ping": now_iso, "source": source, "ping_count": ping_count},
            prefer="resolution=merge-duplicates,return=representation",
        )
        rest_status = up_status
    else:
        # Table not created yet — fall back to live PostgREST root/products ping so DB activity stays active
        db_mode = "rest_schema_ping"
        rest_status, _ = rest_request("GET", "")

    return {
        "status": "alive" if auth_status == 200 else "degraded",
        "supabase_auth_status": auth_status,
        "supabase_auth": auth_body,
        "supabase_db_status": rest_status,
        "db_mode": db_mode,
        "ping_count": ping_count,
        "source": source,
        "timestamp": now_iso,
    }
