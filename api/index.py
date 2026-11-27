from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from fastapi.staticfiles import StaticFiles
from fastapi.responses import JSONResponse
import os

try:
    from .routes import products, threed, admin, sell, auth, orders, keepalive
except ImportError:
    import sys
    sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
    from api.routes import products, threed, admin, sell, auth, orders, keepalive

app = FastAPI(
    title="GILLD Atelier API",
    description="Backend microservices for GILLD high-fashion 3D leather goods atelier & marketplace",
    version="1.0.0"
)

# Enable CORS for frontend & Vercel deployment
app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Include Routers
app.include_router(products.router, prefix="/api")
app.include_router(threed.router, prefix="/api")
app.include_router(admin.router, prefix="/api")
app.include_router(sell.router, prefix="/api")
app.include_router(auth.router, prefix="/api")
app.include_router(orders.router, prefix="/api")
app.include_router(keepalive.router, prefix="/api")

@app.get("/api/health")
def health_check():
    return {
        "status": "online",
        "atelier": "GILLD Maison",
        "service": "Python 3D Engine & Product API",
        "version": "1.0.0"
    }

# Vercel serverless entrypoint
handler = app
