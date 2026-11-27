"""
GILLD Atelier — Unified Local Development Runner
Serves both the Python 3D backend API and the Laravel/Blade high-fashion storefront.
"""

import os
import threading
import uvicorn
from fastapi import Request
from fastapi.responses import HTMLResponse, FileResponse
from fastapi.staticfiles import StaticFiles

# Import existing FastAPI app
from api.index import app
from api.routes.keepalive import keepalive_ping

ROOT_DIR = os.path.dirname(os.path.abspath(__file__))
PUBLIC_DIR = os.path.join(ROOT_DIR, "public")
ASSETS_DIR = os.path.join(PUBLIC_DIR, "assets")

# Ensure static directories
if os.path.exists(ASSETS_DIR):
    app.mount("/assets", StaticFiles(directory=ASSETS_DIR), name="assets")

# Storefront HTML routes
@app.get("/", response_class=HTMLResponse)
async def serve_home():
    return FileResponse(os.path.join(PUBLIC_DIR, "index.html"))

@app.get("/catalog", response_class=HTMLResponse)
async def serve_catalog():
    return FileResponse(os.path.join(PUBLIC_DIR, "catalog", "index.html"))

@app.get("/product/{product_id}", response_class=HTMLResponse)
async def serve_product(product_id: str):
    return FileResponse(os.path.join(PUBLIC_DIR, "product", "index.html"))

@app.get("/sell", response_class=HTMLResponse)
async def serve_sell():
    return FileResponse(os.path.join(PUBLIC_DIR, "sell", "index.html"))

@app.get("/checkout", response_class=HTMLResponse)
async def serve_checkout():
    return FileResponse(os.path.join(PUBLIC_DIR, "checkout", "index.html"))

@app.get("/admin", response_class=HTMLResponse)
async def serve_admin():
    return FileResponse(os.path.join(PUBLIC_DIR, "admin", "index.html"))

@app.get("/admin/create", response_class=HTMLResponse)
async def serve_admin_create():
    return FileResponse(os.path.join(PUBLIC_DIR, "admin", "create", "index.html"))

if __name__ == "__main__":
    print("\n" + "="*60)
    print("  GILLD Atelier — Maison de Maroquinerie et Sculptures")
    print("  Local Fullstack Development Server Active")
    print("="*60)
    print("  > Storefront & 3D Flow:   http://127.0.0.1:8000")
    print("  > Curation Catalog:       http://127.0.0.1:8000/catalog")
    print("  > 3D Product Inspector:   http://127.0.0.1:8000/product/gilld-arcadian-crescent")
    print("  > Consign & Sell in 3D:   http://127.0.0.1:8000/sell")
    print("  > Flutterwave Checkout:   http://127.0.0.1:8000/checkout")
    print("  > Admin Control Panel:    http://127.0.0.1:8000/admin")
    print("  > Add 3D Listing (/admin):http://127.0.0.1:8000/admin/create")
    print("  > Supabase Keep-Alive:    http://127.0.0.1:8000/api/keepalive")
    print("  > Python API & 3D Docs:   http://127.0.0.1:8000/docs")
    print("="*60 + "\n")
    threading.Thread(target=lambda: keepalive_ping(source="local_startup"), daemon=True).start()
    uvicorn.run("run_dev:app", host="127.0.0.1", port=8000, reload=True)
