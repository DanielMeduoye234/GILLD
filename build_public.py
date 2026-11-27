import os
import shutil

ROOT_DIR = os.path.dirname(os.path.abspath(__file__))
FRONTEND_DIR = os.path.join(ROOT_DIR, "frontend")
PUBLIC_DIR = os.path.join(ROOT_DIR, "public")
ASSETS_SRC = os.path.join(FRONTEND_DIR, "public", "assets")
ASSETS_DEST = os.path.join(PUBLIC_DIR, "assets")

def build():
    os.makedirs(PUBLIC_DIR, exist_ok=True)
    os.makedirs(ASSETS_DEST, exist_ok=True)

    # Copy JS assets
    if os.path.exists(ASSETS_SRC):
        shutil.copytree(ASSETS_SRC, ASSETS_DEST, dirs_exist_ok=True)
        print("Copied assets to public/assets")

    # Ensure directories for static routes
    for route in ["catalog", "product", "sell", "checkout", "admin", "admin/create"]:
        os.makedirs(os.path.join(PUBLIC_DIR, route), exist_ok=True)

if __name__ == "__main__":
    build()
