# GILLD — Maison de Maroquinerie et Sculptures Portables

**GILLD** is a high-fashion 3D luxury leather goods atelier and consignment marketplace. Built with an editorial aesthetic inspired by Parisian and Florentine haute maroquinerie (such as *Jacquemus*, *The Row*, *Polène*, and *Khaite*), it pairs a **Laravel** frontend with a **Python (FastAPI)** backend featuring real-time WebGL **3D Flow** showcases, image-to-3D volumetric extrusion, and a dedicated `/admin` listing backoffice.

Pre-configured for seamless zero-config serverless deployment to **Vercel**.

---

## 🏛️ Brand & Aesthetic Direction

- **Brand Name**: **GILLD** (Maison de Maroquinerie)
- **Typographic System**:
  - Display / Headlines: *Italiana* & *Prata* (architectural high-fashion serif)
  - Functional / Body: *Plus Jakarta Sans* (crisp, precise, modern)
  - Logo: Handcrafted serif wordmark with letterspaced tracking (`tracking-ultra`) and an architectural interlocking buckle monogram clasp emblem.
- **Color Palette**:
  - `Obsidian Noir` (`#0E0D0C`) & `Midnight Espresso` (`#1E1C1A`)
  - `Fine Alabaster Stone` (`#FAF8F5`) & `Warm Linen` (`#F3F0EA`)
  - `Burnished Gilt Brass` (`#C5A880` / `#D4AF37`)
  - `Polished Palladium` (`#DFE3E6`)
  - `Cuir Oxblood` (`#4D1C22`)

---

## 🔮 3D Functionality & "3D Flow"

1. **Interactive 3D Flow Showcase (`three-flow.js`)**:
   - Zero-gravity interactive WebGL floating canvas in the homepage hero.
   - Responds to cursor parallax, inertia dragging, and touch gestures.
   - Real-time silhouette switcher:
     - *The Arcadian Crescent* (Sculptural curved saddle silhouette)
     - *The Obelisk Trapeze* (Cantilevered architectural tote)
     - *The Monolith Baguette* (Horizontal flap with magnetic catch)
     - *The Cylinder Trunk* (Steamed poplar frame barrel bag)
     - *The Origami Envelope* (Faceted geometric seamless fold)
   - Live PBR material colorway swatches & hardware finishes (Champagne Gold / Brushed Palladium).
   - Wireframe mesh structure inspection mode.

2. **3D Product Inspector Studio (`three-viewer.js`)**:
   - Full 360-degree orbit controls with inertia damping and zoom.
   - Studio lighting presets: *Daylight*, *Golden Hour Runway*, *Darkroom Noir*.
   - Live leather color and hardware swatches.
   - Architectural dimension calipers (Width, Height, Depth in cm).

3. **2D Image to 3D View Flow (`image-to-3d.js` & Python Backend)**:
   - When a user or consignor uploads a 2D bag photo, the Python backend extracts dominant leather tone, contour aspect ratio, and normal depth relief.
   - The WebGL engine renders the bag as a volumetric 3D dimensional relief with lighting reflections and 3D orbit capability.

---

## ⚙️ Architecture & Tech Stack

```
GILLD/
├── api/                           # Python Backend (FastAPI / Serverless)
│   ├── index.py                   # Main FastAPI entry point & Vercel handler
│   ├── models.py                  # Pydantic schemas (Product, 3D Config, Consignment)
│   ├── database.py                # Database persistence layer with initial curated bags
│   ├── routes/
│   │   ├── products.py            # CRUD endpoints for products
│   │   ├── threed.py              # 3D image analysis & silhouette specs
│   │   ├── admin.py               # /admin endpoints (metrics, status toggle)
│   │   └── sell.py                # Consignment submissions
│   └── requirements.txt           # Python dependencies (fastapi, uvicorn, pydantic, pillow)
│
├── frontend/                      # Laravel 11 Project
│   ├── app/
│   │   └── Http/Controllers/
│   │       ├── ProductController.php  # Catalog & product showcase
│   │       ├── AdminController.php    # Backoffice listing management
│   │       ├── SellerController.php   # Consignment submissions
│   │       └── ThreeDController.php   # Python 3D service proxy
│   ├── routes/
│   │   └── web.php                # Web routes (/, /catalog, /product/{id}, /sell, /admin)
│   ├── resources/views/           # Blade templates (editorial layouts & views)
│   │   ├── layouts/app.blade.php
│   │   ├── layouts/admin.blade.php
│   │   └── pages/
│   │       ├── home.blade.php
│   │       ├── catalog.blade.php
│   │       ├── product.blade.php
│   │       ├── sell.blade.php
│   │       └── admin/
│   │           ├── index.blade.php
│   │           └── create.blade.php
│   ├── composer.json
│   ├── artisan
│   └── .env.example
│
├── public/                        # Compiled production frontend & WebGL assets
│   ├── assets/js/
│   │   ├── three-bag-generator.js # Procedural 3D luxury bag geometries
│   │   ├── three-flow.js          # Interactive 3D flow hero engine
│   │   ├── three-viewer.js        # 360° product inspector studio
│   │   └── image-to-3d.js         # Volumetric 2D image-to-3D viewer
│   ├── index.html                 # Homepage with 3D Flow
│   ├── catalog/index.html         # Curated catalog
│   ├── product/index.html         # 3D Product Inspector
│   ├── sell/index.html            # Consign with 3D Preview
│   └── admin/
│       ├── index.html             # Admin Dashboard
│       └── create/index.html      # Add 3D Piece
│
├── run_dev.py                     # Unified development server
├── vercel.json                    # Vercel Serverless deployment config
└── test_app.py                    # Automated test verification suite
```

---

## 🚀 Running Locally

1. **Activate the virtual environment**:
   ```bash
   # Windows PowerShell / CMD
   .venv\Scripts\activate
   ```

2. **Start the unified development server**:
   ```bash
   python run_dev.py
   ```

3. Open your browser:
   - **Storefront & 3D Flow**: `http://127.0.0.1:8000`
   - **Curation Catalog**: `http://127.0.0.1:8000/catalog`
   - **3D Inspector Studio**: `http://127.0.0.1:8000/product/gilld-arcadian-crescent`
   - **Consign & Sell in 3D**: `http://127.0.0.1:8000/sell`
   - **Admin Backoffice**: `http://127.0.0.1:8000/admin`
   - **Add 3D Listing**: `http://127.0.0.1:8000/admin/create`
   - **Interactive API Docs**: `http://127.0.0.1:8000/docs`

---

## ☁️ Deploying to Vercel

The project is structured with `vercel.json` for unified deployment:

```bash
# Install Vercel CLI if needed
npm install -g vercel

# Deploy
vercel
```

Vercel automatically:
- Mounts `api/index.py` using `@vercel/python` serverless functions for all `/api/*` endpoints.
- Serves the static `public/` directory at the edge for instant load times and WebGL performance.

---

## 🛡️ Admin Controls (`/admin`)

- **Inventory Dashboard**: View total inventory value, active 3D models count, total pieces, and incoming consignment inquiries.
- **Status Switching**: Instantly switch listings between `Available`, `Reserved`, `Sold`, and `Draft`.
- **Add Piece & 3D Generation**: Upload or link bag imagery, select procedural silhouettes, calibrate leather tones and hardware finishes with a real-time 3D canvas preview before publishing.
- **Instant 3D Modal**: Inspect any catalog piece in full 3D directly inside the admin panel.
