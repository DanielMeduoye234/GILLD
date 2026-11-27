import json
import os
import urllib.error
import urllib.request
from typing import Any, Dict, Optional, Tuple

ROOT_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ENV_FILE = os.path.join(ROOT_DIR, ".env")


def _load_dotenv():
    if not os.path.exists(ENV_FILE):
        return
    try:
        with open(ENV_FILE, "r", encoding="utf-8") as f:
            for line in f:
                line = line.strip()
                if not line or line.startswith("#") or "=" not in line:
                    continue
                k, v = line.split("=", 1)
                k = k.strip()
                v = v.strip().strip('"').strip("'")
                if k and k not in os.environ:
                    os.environ[k] = v
    except Exception:
        pass


_load_dotenv()


def get_supabase_url() -> str:
    _load_dotenv()
    return os.environ.get("SUPABASE_URL", "").rstrip("/")


def get_anon_key() -> str:
    _load_dotenv()
    return os.environ.get("SUPABASE_ANON_KEY", "")


def get_service_role_key() -> str:
    _load_dotenv()
    return os.environ.get("SUPABASE_SERVICE_ROLE_KEY", "")


def get_public_config() -> Dict[str, str]:
    _load_dotenv()
    return {
        "supabase_url": get_supabase_url(),
        "supabase_anon_key": get_anon_key(),
        "flutterwave_public_key": os.environ.get("FLW_PUBLIC_KEY", "FLWPUBK_TEST-SANDBOXDEMOKEY-X"),
    }


def _http_json(
    url: str,
    method: str = "GET",
    headers: Optional[Dict[str, str]] = None,
    payload: Any = None,
    timeout: int = 8,
) -> Tuple[int, Any]:
    body_bytes = None
    req_headers = dict(headers or {})
    if payload is not None:
        body_bytes = json.dumps(payload).encode("utf-8")
        req_headers.setdefault("Content-Type", "application/json")

    req = urllib.request.Request(url, data=body_bytes, headers=req_headers, method=method)
    try:
        with urllib.request.urlopen(req, timeout=timeout) as resp:
            raw = resp.read().decode("utf-8")
            if not raw:
                return resp.status, None
            try:
                return resp.status, json.loads(raw)
            except Exception:
                return resp.status, raw
    except urllib.error.HTTPError as e:
        raw = e.read().decode("utf-8", errors="ignore")
        try:
            return e.code, json.loads(raw)
        except Exception:
            return e.code, {"message": raw or str(e)}
    except Exception as e:
        return 0, {"message": str(e)}


def rest_request(
    method: str,
    table: str,
    query: str = "",
    payload: Any = None,
    use_service_role: bool = True,
    prefer: Optional[str] = None,
) -> Tuple[int, Any]:
    base = get_supabase_url()
    key = get_service_role_key() if use_service_role else get_anon_key()
    if not base or not key:
        return 0, {"message": "Supabase credentials not configured"}

    q = f"?{query.lstrip('?')}" if query else ""
    url = f"{base}/rest/v1/{table}{q}" if table else f"{base}/rest/v1/"
    headers = {
        "apikey": key,
        "Authorization": f"Bearer {key}",
    }
    if prefer:
        headers["Prefer"] = prefer
    return _http_json(url, method=method, headers=headers, payload=payload)


def auth_signup(email: str, password: str, full_name: str = "") -> Tuple[int, Any]:
    base = get_supabase_url()
    anon = get_anon_key()
    if not base or not anon:
        return 503, {"message": "Supabase Auth not configured"}
    return _http_json(
        f"{base}/auth/v1/signup",
        method="POST",
        headers={"apikey": anon},
        payload={
            "email": email,
            "password": password,
            "data": {"full_name": full_name} if full_name else {},
        },
    )


def auth_login(email: str, password: str) -> Tuple[int, Any]:
    base = get_supabase_url()
    anon = get_anon_key()
    if not base or not anon:
        return 503, {"message": "Supabase Auth not configured"}
    return _http_json(
        f"{base}/auth/v1/token?grant_type=password",
        method="POST",
        headers={"apikey": anon},
        payload={"email": email, "password": password},
    )


def auth_logout(access_token: str) -> Tuple[int, Any]:
    base = get_supabase_url()
    anon = get_anon_key()
    if not base or not anon:
        return 503, {"message": "Supabase Auth not configured"}
    return _http_json(
        f"{base}/auth/v1/logout",
        method="POST",
        headers={"apikey": anon, "Authorization": f"Bearer {access_token}"},
    )


def auth_get_user(access_token: str) -> Tuple[int, Any]:
    base = get_supabase_url()
    anon = get_anon_key()
    if not base or not anon:
        return 503, {"message": "Supabase Auth not configured"}
    return _http_json(
        f"{base}/auth/v1/user",
        method="GET",
        headers={"apikey": anon, "Authorization": f"Bearer {access_token}"},
    )


def auth_health() -> Tuple[int, Any]:
    base = get_supabase_url()
    anon = get_anon_key()
    if not base or not anon:
        return 0, {"message": "Supabase not configured"}
    return _http_json(
        f"{base}/auth/v1/health",
        method="GET",
        headers={"apikey": anon},
    )
