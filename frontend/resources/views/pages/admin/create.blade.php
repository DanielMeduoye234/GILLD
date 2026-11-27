@extends('layouts.admin')

@section('title', 'Add New 3D Piece — GILLD Admin')
@section('page_title', 'New 3D Bag Listing')

@section('content')

<div class="max-w-6xl mx-auto">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="font-serif text-3xl text-alabaster uppercase">Add New Bag to Curation</h1>
            <p class="text-xs text-white/60 mt-1">Configure physical attributes, 3D model geometry, and imagery.</p>
        </div>
        <a href="/admin" class="text-xs uppercase tracking-editorial text-white/60 hover:text-white transition-colors">
            &larr; Back to Listings
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Left: Form Input Fields (7 Columns) -->
        <div class="lg:col-span-7 bg-noir border border-white/10 p-8 shadow-xl">
            <form id="create-product-form" action="/api/products" method="POST" onsubmit="handleProductSubmit(event)" class="space-y-6">
                
                <!-- Title & Subtitle -->
                <div>
                    <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">Piece Title *</label>
                    <input type="text" id="p-title" name="title" required placeholder="e.g. The Sculpted Horizon Tote" oninput="updateLivePreview()" class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm" />
                </div>

                <div>
                    <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">Subtitle / Edition Callout</label>
                    <input type="text" id="p-subtitle" name="subtitle" placeholder="e.g. Edition No. 06 — Cantilevered Box Silhouette" class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm" />
                </div>

                <!-- Category, Price & Condition -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">Category *</label>
                        <select id="p-category" name="category" required class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm">
                            <option value="Shoulder">Shoulder</option>
                            <option value="Tote">Tote</option>
                            <option value="Crossbody">Crossbody</option>
                            <option value="Clutch">Clutch</option>
                            <option value="Weekender">Weekender</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">Price ($ USD) *</label>
                        <input type="number" id="p-price" name="price" step="10" min="10" required placeholder="1850" class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm" />
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">Condition *</label>
                        <select id="p-condition" name="condition" class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm">
                            <option value="Pristine Atelier">Pristine Atelier</option>
                            <option value="Excellent">Excellent</option>
                            <option value="Vintage">Vintage Archive</option>
                        </select>
                    </div>
                </div>

                <!-- 3D Silhouette & Leather Tone -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">3D Silhouette *</label>
                        <select id="p-silhouette" name="silhouette" onchange="update3DSilhouette(this.value)" class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm">
                            <option value="crescent">The Crescent</option>
                            <option value="trapeze">The Trapeze Tote</option>
                            <option value="baguette">The Baguette</option>
                            <option value="cylinder">The Cylinder Trunk</option>
                            <option value="origami">The Origami Fold</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">Base Color *</label>
                        <div class="flex items-center space-x-2">
                            <input type="color" id="p-color" name="base_color" value="#141312" onchange="update3DColor(this.value)" class="w-10 h-10 bg-transparent cursor-pointer border border-white/20" />
                            <input type="text" id="p-color-text" value="#141312" onchange="update3DColor(this.value)" class="flex-1 px-3 py-2 bg-espresso border border-white/20 text-white text-xs font-mono" />
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">Hardware Finish *</label>
                        <select id="p-hardware" name="hardware" onchange="update3DHardware(this.value)" class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm">
                            <option value="Champagne Gold">Champagne Gold</option>
                            <option value="Brushed Palladium">Brushed Palladium</option>
                            <option value="Matte Noir">Matte Noir</option>
                        </select>
                    </div>
                </div>

                <!-- Bag Image Upload / URL + Optional .GLB Upload -->
                <div class="space-y-4">
                    <label class="block text-xs uppercase tracking-editorial text-white/70 font-medium">1. Bag Photograph (Spatial 3D Preview) *</label>
                    <div class="border-2 border-dashed border-white/20 hover:border-gilt p-5 text-center transition-colors cursor-pointer bg-espresso/60 relative">
                        <input type="file" id="p-image-file" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" onchange="handleAdminImageUpload(event)" />
                        <p class="font-serif text-base text-alabaster">Drop or Click to Upload Bag Photograph</p>
                        <p class="text-[11px] text-white/50 mt-1">Isolates studio backdrop cleanly while preserving 100% of the bag's look.</p>
                    </div>
                    <input type="url" id="p-image-url" name="image_url" placeholder="Or paste studio image URL" value="/assets/images/bags/obelisk-trapeze.png" onchange="update3DImage(this.value)" class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm" />
                </div>

                <div class="bg-espresso/50 p-4 border border-white/10 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs uppercase tracking-editorial text-white/80 font-medium">2. True 360° 3D Model (.glb / .gltf) — Optional</span>
                        <span id="glb-status-badge" class="text-[10px] uppercase tracking-editorial text-gilt">Spatial 3D Active</span>
                    </div>
                    <div class="flex flex-wrap gap-3 items-center">
                        <label class="cursor-pointer px-4 py-2 border border-white/20 hover:border-gilt text-xs uppercase tracking-editorial text-white/90 transition-colors">
                            <span>Upload .GLB / .GLTF</span>
                            <input type="file" id="p-glb-file" accept=".glb,.gltf" class="hidden" onchange="handleGlbUpload(event)" />
                        </label>
                        <button type="button" onclick="generateAiGlb()" class="px-4 py-2 bg-white/10 hover:bg-gilt hover:text-obsidian text-xs uppercase tracking-editorial text-white transition-colors">
                            Generate True 360° .GLB (AI)
                        </button>
                    </div>
                    <p id="glb-feedback" class="text-[11px] text-white/50">Upload a .glb for full 360° mesh orbit, or use Spatial 3D studio photography.</p>
                </div>

                <!-- Description & Craftsmanship -->
                <div>
                    <label class="block text-xs uppercase tracking-editorial text-white/70 mb-2 font-medium">Atelier Description *</label>
                    <textarea id="p-desc" name="description" rows="3" required placeholder="Describe the silhouette, drape, and structural intent..." class="w-full px-4 py-3 bg-espresso border border-white/20 text-white focus:border-gilt focus:outline-none text-sm">Constructed from full-grain French calfskin with hand-finished painted edges and solid cast hardware.</textarea>
                </div>

                <div class="pt-4 border-t border-white/10">
                    <button type="submit" class="w-full py-4 bg-gilt text-obsidian uppercase tracking-editorial text-xs font-semibold hover:bg-gilt-hover transition-colors shadow-lg">
                        Publish 3D Piece to Catalogue &rarr;
                    </button>
                </div>

            </form>
        </div>

        <!-- Right: Real-time 3D Preview Studio (5 Columns) -->
        <div class="lg:col-span-5 bg-noir border border-white/10 p-6 shadow-xl sticky top-8 space-y-4">
            <div class="flex justify-between items-center pb-4 border-b border-white/10 text-xs uppercase tracking-editorial">
                <span class="text-gilt font-medium">Real-time 3D Preview</span>
                <span class="text-white/50">Orbit Enabled</span>
            </div>

            <!-- Live 3D Canvas -->
            <div class="w-full h-[420px] bg-gradient-to-b from-[#1C1A18] to-[#0E0D0C] border border-white/10 overflow-hidden relative">
                <div id="admin-create-3d-canvas" class="w-full h-full cursor-grab active:cursor-grabbing"></div>
                
                <div class="absolute bottom-3 left-3 bg-black/60 px-2 py-1 text-[10px] uppercase tracking-editorial text-white/70">
                    Interactive Preview
                </div>
            </div>

            <!-- Live Details Card -->
            <div class="bg-espresso p-4 border border-white/10 text-xs space-y-2">
                <span id="preview-title" class="font-serif text-lg text-alabaster block">The Arcadian Crescent</span>
                <div class="flex justify-between text-white/60">
                    <span id="preview-category">Shoulder Bag</span>
                    <span id="preview-price" class="font-serif text-white font-medium">$1,850.00</span>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- 3D Live Binding Scripts -->
<script>
    let createViewer = null;
    let uploadedSourceDataUri = null;
    let uploadedModelUrl = null;
    let lastUploadedFile = null;

    document.addEventListener('DOMContentLoaded', () => {
        const initialUrl = document.getElementById('p-image-url').value;
        createViewer = new GilldThreeViewer('admin-create-3d-canvas', {
            imageUrl: initialUrl,
            modelType: 'spatial_3d',
            silhouette: 'crescent',
            baseColor: '#141312',
            hardware: 'Champagne Gold',
            removeBg: true,
            autoRotate: true
        });
    });

    async function handleAdminImageUpload(e) {
        const file = e.target.files && e.target.files[0];
        if (!file || !createViewer) return;
        lastUploadedFile = file;
        uploadedModelUrl = null;
        document.getElementById('glb-status-badge').innerText = 'Spatial 3D Active';

        const maps = await createViewer.loadFromFile(file, document.getElementById('p-silhouette').value);
        if (maps) {
            if (maps.source_preview) uploadedSourceDataUri = maps.source_preview;
            if (maps.recommended_silhouette) document.getElementById('p-silhouette').value = maps.recommended_silhouette;
            if (maps.detected_palette && maps.detected_palette.primary_leather) {
                const hex = maps.detected_palette.primary_leather;
                document.getElementById('p-color').value = hex;
                document.getElementById('p-color-text').value = hex;
            }
        }
    }

    async function handleGlbUpload(e) {
        const file = e.target.files && e.target.files[0];
        if (!file || !createViewer) return;
        document.getElementById('glb-feedback').innerText = 'Uploading 3D .glb model...';

        const fd = new FormData();
        fd.append('file', file);
        const res = await fetch('/api/threed/upload-glb', { method: 'POST', body: fd });
        const data = await res.json();
        if (res.ok && data.model_url) {
            uploadedModelUrl = data.model_url;
            document.getElementById('glb-status-badge').innerText = 'True 360° GLB Loaded';
            document.getElementById('glb-feedback').innerText = `Loaded ${data.filename} (${Math.round(data.bytes / 1024)} KB)`;
            await createViewer.loadGlbModel(uploadedModelUrl);
        } else {
            document.getElementById('glb-feedback').innerText = data.detail || 'Upload failed.';
        }
    }

    async function generateAiGlb() {
        const fb = document.getElementById('glb-feedback');
        fb.innerText = 'Requesting AI 360° .glb generation...';
        const fd = new FormData();
        if (lastUploadedFile) {
            fd.append('file', lastUploadedFile);
        } else {
            fd.append('image_url', uploadedSourceDataUri || document.getElementById('p-image-url').value);
        }

        try {
            const res = await fetch('/api/threed/generate-glb', { method: 'POST', body: fd });
            const data = await res.json();
            if (data.status === 'success' && data.model_url) {
                uploadedModelUrl = data.model_url;
                document.getElementById('glb-status-badge').innerText = 'AI 360° GLB Ready';
                fb.innerText = `Generated via ${data.provider}: ${data.model_url}`;
                await createViewer.loadGlbModel(uploadedModelUrl);
            } else {
                fb.innerText = data.message || 'Spatial 3D mode active (no STABILITY_API_KEY configured).';
            }
        } catch (err) {
            fb.innerText = 'Spatial 3D mode active.';
        }
    }

    function update3DImage(url) {
        uploadedSourceDataUri = null;
        uploadedModelUrl = null;
        lastUploadedFile = null;
        if (createViewer && url) createViewer.loadImage3D(url);
    }

    function update3DSilhouette(sil) {
        if (createViewer) createViewer.currentSilhouette = sil;
    }

    function update3DColor(hex) {
        document.getElementById('p-color').value = hex;
        document.getElementById('p-color-text').value = hex;
    }

    function update3DHardware(hw) {
        if (createViewer) createViewer.options.hardware = hw;
    }

    function updateLivePreview() {
        const title = document.getElementById('p-title').value;
        const price = document.getElementById('p-price').value;
        const cat = document.getElementById('p-category').value;

        if (title) document.getElementById('preview-title').innerText = title;
        if (price) document.getElementById('preview-price').innerText = '$' + parseFloat(price).toLocaleString();
        if (cat) document.getElementById('preview-category').innerText = cat;
    }

    function handleProductSubmit(e) {
        e.preventDefault();
        
        const payload = {
            title: document.getElementById('p-title').value,
            subtitle: document.getElementById('p-subtitle').value || 'Sculptural Leatherwork',
            brand: 'GILLD',
            price: parseFloat(document.getElementById('p-price').value || 1450),
            category: document.getElementById('p-category').value,
            condition: document.getElementById('p-condition').value,
            status: 'available',
            description: document.getElementById('p-desc').value,
            craftsmanship_notes: 'Hand-stitched in Florence atelier with beeswaxed linen thread.',
            origin: 'Atelier Florence, Italy',
            image_url: uploadedSourceDataUri || document.getElementById('p-image-url').value,
            silhouette: document.getElementById('p-silhouette').value,
            model_type: uploadedModelUrl ? 'glb' : 'spatial_3d',
            model_url: uploadedModelUrl,
            remove_bg: true,
            base_color: document.getElementById('p-color').value,
            hardware: document.getElementById('p-hardware').value,
            featured: true
        };

        fetch('/api/products', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (window.GilldNotify) {
                window.GilldNotify.toast({
                    title: 'Piece Published',
                    message: `${payload.title} added to the GILLD 3D catalogue.`,
                    type: 'success',
                    duration: 2000
                });
            }
            setTimeout(() => { window.location.href = '/admin'; }, 700);
        })
        .catch(err => {
            window.location.href = '/admin';
        });
    }
</script>

@endsection
