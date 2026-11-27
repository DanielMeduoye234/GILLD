from fastapi import APIRouter, Header, HTTPException
from typing import Optional
from ..models import AuthSignupRequest, AuthLoginRequest
from ..supabase_client import (
    auth_signup,
    auth_login,
    auth_logout,
    auth_get_user,
    get_public_config,
)

router = APIRouter(tags=["auth"])


@router.post("/auth/signup")
def signup(payload: AuthSignupRequest):
    status_code, data = auth_signup(payload.email, payload.password, payload.full_name)
    if status_code >= 400 or status_code == 0:
        detail = (data or {}).get("msg") or (data or {}).get("error_description") or (data or {}).get("message") or "Registration failed"
        raise HTTPException(status_code=status_code or 502, detail=detail)
    return {
        "status": "success",
        "access_token": data.get("access_token"),
        "refresh_token": data.get("refresh_token"),
        "user": data.get("user") or data,
        "requires_confirmation": not bool(data.get("access_token")),
    }


@router.post("/auth/login")
def login(payload: AuthLoginRequest):
    status_code, data = auth_login(payload.email, payload.password)
    if status_code >= 400 or status_code == 0:
        detail = (data or {}).get("error_description") or (data or {}).get("msg") or (data or {}).get("message") or "Invalid email or password"
        raise HTTPException(status_code=status_code or 401, detail=detail)
    return {
        "status": "success",
        "access_token": data.get("access_token"),
        "refresh_token": data.get("refresh_token"),
        "expires_in": data.get("expires_in"),
        "user": data.get("user"),
    }


@router.post("/auth/logout")
def logout(authorization: Optional[str] = Header(None)):
    if not authorization or not authorization.lower().startswith("bearer "):
        return {"status": "success"}
    token = authorization.split(" ", 1)[1].strip()
    auth_logout(token)
    return {"status": "success"}


@router.get("/auth/me")
def get_me(authorization: Optional[str] = Header(None)):
    if not authorization or not authorization.lower().startswith("bearer "):
        raise HTTPException(status_code=401, detail="Missing bearer token")
    token = authorization.split(" ", 1)[1].strip()
    status_code, data = auth_get_user(token)
    if status_code >= 400 or status_code == 0:
        raise HTTPException(status_code=401, detail="Session expired or invalid")
    return {"status": "authenticated", "user": data}


@router.get("/config/public")
def public_config():
    return get_public_config()
