@extends('layouts.app')

@section('title', 'Consign Your Bag with 3D Simulation — GILLD Atelier')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-12">
    
    <!-- Header -->
    <div class="max-w-3xl mb-12">
        <span class="text-[11px] uppercase tracking-editorial text-gilt font-semibold">Seller & Consignment Atelier</span>
        <h1 class="font-serif text-4xl sm:text-6xl text-obsidian uppercase mt-2">Consign Your Bag</h1>
        <p class="text-xs sm:text-sm text-stone/70 mt-4 leading-relaxed font-light">
            List your luxury or artisanal bag into the GILLD marketplace. Upload a photograph to trigger our automated Python 3D pipeline — buyers can inspect your piece in interactive 3D flow before acquiring.
        </p>
    </div>

    @if(session('submitted'))
    <div class="bg-white border-2 border-gilt p-8 mb-12 shadow-sm">
        <div class="flex items-start space-x-4">
            <div class="w-8 h-8 rounded-full bg-gilt text-obsidian flex items-center justify-center font-bold">✓</div>
            <div>
                <h3 class="font-serif text-2xl text-obsidian">Consignment Dossier Successfully Registered</h3>
                <p class="text-xs text-stone/70 mt-1">
                    Your piece has been ingested with Reference ID: <strong class="font-mono text-obsidian font-semibold">{{ session('submission_id') }}</strong>.
                    Our curators in Florence are verifying provenance and will finalize the 3D showcase within 24 hours.
                </p>
                <div class="mt-4">
                    <a href="/catalog" class="px-6 py-2.5 bg-obsidian text-alabaster uppercase tracking-editorial text-xs hover:bg-gilt hover:text-obsidian transition-colors inline-block">
                        Return to Storefront
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Left: Upload & Interactive 3D Simulation Viewport (6 Columns) -->
        <div class="lg:col-span-6 bg-white border border-stone/10 p-6 shadow-sm space-y-6">
            
            <div class="flex justify-between items-center pb-4 border-b border-stone/10 text-xs uppercase tracking-editorial">
                <span class="font-medium text-obsidian flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Instant 3D Volumetric Preview</span>
                </span>
                <span id="preview-mode-tag" class="text-stone/60">3D Simulation Ready</span>
            </div>

            <!-- Upload Photo Drop Area -->
            <div>
                <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">1. Upload Bag Photograph</label>
                <div id="drop-zone" class="border-2 border-dashed border-stone/20 hover:border-gilt p-8 text-center transition-colors cursor-pointer bg-linen/30 relative">
                    <input type="file" id="bag-image-input" accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer w-full h-full" onchange="handleImageUpload(event)" />
                    <svg class="w-10 h-10 mx-auto text-stone/40 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <p class="font-serif text-base text-obsidian">Click or drag & drop photograph of bag</p>
                    <p class="text-[11px] text-stone/60 mt-1">PNG, JPG or WEBP. Automatically triggers 3D depth and tone extraction.</p>
                </div>
            </div>

            <!-- 3D Preview Canvas Viewport -->
            <div>
                <div class="flex justify-between items-center mb-2">
                    <label class="block text-xs uppercase tracking-editorial text-stone/70 font-medium">2. Interactive 3D Model Output</label>
                    <div class="flex space-x-2 text-[10px] uppercase tracking-editorial">
                        <button onclick="togglePreviewType('extrusion')" id="btn-mode-extrusion" class="px-2 py-0.5 bg-obsidian text-alabaster">3D Dimensional View</button>
                        <button onclick="togglePreviewType('silhouette')" id="btn-mode-silhouette" class="px-2 py-0.5 bg-linen text-obsidian">Geometric Mesh</button>
                    </div>
                </div>
                
                <div class="relative w-full h-[380px] bg-gradient-to-b from-[#F7F6F2] to-[#ECEAE4] border border-stone/10 overflow-hidden">
                    <div id="seller-3d-canvas" class="w-full h-full cursor-grab active:cursor-grabbing"></div>
                    
                    <div id="ai-processing-pill" class="hidden absolute top-4 left-4 bg-obsidian/90 text-alabaster text-[10px] tracking-editorial uppercase px-3 py-1.5 backdrop-blur-sm flex items-center space-x-2">
                        <span class="w-2 h-2 rounded-full bg-gilt animate-ping"></span>
                        <span id="ai-status-text">Python Engine: Generating 3D Depth...</span>
                    </div>

                    <div class="absolute bottom-3 left-3 text-[10px] uppercase tracking-editorial text-stone/60 bg-white/80 px-2 py-1">
                        Orbit with Cursor · 360° Inspection
                    </div>
                </div>
            </div>

            <!-- Background Cutout Control -->
            <div class="bg-linen/50 p-4 border border-stone/10">
                <label class="flex items-center justify-between text-xs uppercase tracking-editorial text-stone/80 cursor-pointer">
                    <span>Background Cutout (Studio Isolation)</span>
                    <input id="sell-removebg-toggle" type="checkbox" checked onchange="updateSellRemoveBg(this.checked)" class="accent-[#0E0D0C] w-4 h-4" />
                </label>
            </div>

            <!-- Detected Parameters Breakdown -->
            <div id="detected-specs" class="grid grid-cols-2 gap-3 text-xs bg-linen/50 p-4 border border-stone/10">
                <div>
                    <span class="text-stone/50 text-[10px] uppercase tracking-editorial block">Detected Tone</span>
                    <div class="flex items-center space-x-2 mt-1">
                        <span id="detected-color-chip" class="w-4 h-4 rounded-full bg-[#141312] border border-stone/30"></span>
                        <span id="detected-color-text" class="font-mono text-[11px] text-obsidian font-medium">#141312 (Noir)</span>
                    </div>
                </div>
                <div>
                    <span class="text-stone/50 text-[10px] uppercase tracking-editorial block">Recommended Silhouette</span>
                    <span id="detected-silhouette-text" class="font-serif text-sm text-obsidian mt-1 block">The Crescent</span>
                </div>
            </div>

        </div>

        <!-- Right: Consignment Submission Form (6 Columns) -->
        <div class="lg:col-span-6 bg-white border border-stone/10 p-8 shadow-sm">
            <h2 class="font-serif text-2xl text-obsidian uppercase mb-6 pb-4 border-b border-stone/10">Piece Details & Asking Price</h2>

            <form action="/sell" method="POST" class="space-y-6">
                <!-- Bag Title -->
                <div>
                    <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">Bag Name / Model *</label>
                    <input type="text" name="bag_title" id="form-bag-title" required placeholder="e.g. Sculptural Arc Shoulder Bag" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                </div>

                <!-- Designer / Maison -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">Designer / Brand *</label>
                        <input type="text" name="designer" required placeholder="e.g. GILLD / Maison Archive" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">Category *</label>
                        <select name="category" required class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white">
                            <option value="Shoulder">Shoulder Silhouette</option>
                            <option value="Tote">Architectural Tote</option>
                            <option value="Crossbody">Crossbody</option>
                            <option value="Clutch">Origami Clutch</option>
                            <option value="Weekender">Weekender / Trunk</option>
                        </select>
                    </div>
                </div>

                <!-- 3D Silhouette Matching -->
                <div>
                    <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">3D Silhouette Model *</label>
                    <select name="silhouette" id="form-silhouette" onchange="handleSilhouetteChange(this.value)" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white">
                        <option value="crescent">The Arcadian Crescent (Curved Shoulder)</option>
                        <option value="trapeze">The Obelisk Trapeze (Box Tote)</option>
                        <option value="baguette">The Monolith Baguette (Horizontal Flap)</option>
                        <option value="cylinder">The Cylinder Trunk (Rigid Barrel)</option>
                        <option value="origami">The Origami Fold (Faceted Geometric)</option>
                    </select>
                </div>

                <!-- Asking Price & Condition -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">Asking Price ($ USD) *</label>
                        <input type="number" name="estimated_price" step="10" min="50" required placeholder="1450" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">Condition Grade *</label>
                        <select name="condition" required class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white">
                            <option value="Pristine Atelier">Pristine / Unworn with Dustbag</option>
                            <option value="Excellent">Excellent / Minimal Patina</option>
                            <option value="Very Good">Very Good Vintage</option>
                        </select>
                    </div>
                </div>

                <!-- Leather & Hardware Details -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">Leather Type *</label>
                        <input type="text" name="leather_type" required placeholder="e.g. French Box Calf" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-editorial text-stone/70 mb-2 font-medium">Hardware Finish *</label>
                        <select name="hardware" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white">
                            <option value="Champagne Gold">24k Champagne Gold</option>
                            <option value="Brushed Palladium">Brushed Palladium</option>
                            <option value="Matte Noir">Matte Noir Gunmetal</option>
                        </select>
                    </div>
                </div>

                <!-- Seller Contact -->
                <div class="border-t border-stone/10 pt-4 space-y-4">
                    <span class="text-xs uppercase tracking-editorial text-stone/70 block font-medium">Seller Information</span>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="seller_name" required placeholder="Full Name *" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                        </div>
                        <div>
                            <input type="email" name="seller_email" required placeholder="Email Address *" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-4 bg-obsidian text-alabaster uppercase tracking-editorial text-xs font-semibold hover:bg-gilt hover:text-obsidian transition-colors shadow-lg">
                    Submit Consignment & Launch 3D Listing &rarr;
                </button>
            </form>
        </div>

    </div>

</div>

<!-- Seller 3D Simulation Scripts -->
<script>
    let imageTo3dInstance = null;
    let proceduralInstance = null;
    let currentPreviewMode = 'extrusion';
    let uploadedImageUrl = '/assets/images/bags/arcadian-crescent.png';

    document.addEventListener('DOMContentLoaded', () => {
        // Initialize Spatial 3D stage
        imageTo3dInstance = new GilldImageTo3D('seller-3d-canvas', {
            defaultImageUrl: uploadedImageUrl,
            removeBg: true
        });
    });

    async function handleImageUpload(e) {
        const file = e.target.files[0];
        if (!file || !imageTo3dInstance) return;

        const pill = document.getElementById('ai-processing-pill');
        if (pill) pill.classList.remove('hidden');

        try {
            const maps = await imageTo3dInstance.loadFromFile(file, document.getElementById('form-silhouette').value);
            if (maps) {
                uploadedImageUrl = maps.source_preview || maps.albedo_map || uploadedImageUrl;
                if (maps.detected_palette) {
                    document.getElementById('detected-color-chip').style.backgroundColor = maps.detected_palette.primary_leather;
                    document.getElementById('detected-color-text').innerText = maps.detected_palette.primary_leather;
                }
                if (maps.recommended_silhouette) {
                    document.getElementById('detected-silhouette-text').innerText = maps.recommended_silhouette.toUpperCase();
                    document.getElementById('form-silhouette').value = maps.recommended_silhouette;
                }
            }
        } catch (err) {
            console.error(err);
        } finally {
            if (pill) pill.classList.add('hidden');
        }
    }

    function updateSellRemoveBg(enabled) {
        if (imageTo3dInstance) imageTo3dInstance.setRemoveBg(enabled);
    }

    function togglePreviewType(mode) {
        currentPreviewMode = mode;
        const btnExt = document.getElementById('btn-mode-extrusion');
        const btnSil = document.getElementById('btn-mode-silhouette');

        if (mode === 'extrusion') {
            btnExt.classList.add('bg-obsidian', 'text-alabaster');
            btnExt.classList.remove('bg-linen', 'text-obsidian');
            btnSil.classList.add('bg-linen', 'text-obsidian');
            btnSil.classList.remove('bg-obsidian', 'text-alabaster');

            imageTo3dInstance = new GilldImageTo3D('seller-3d-canvas', {
                defaultImageUrl: uploadedImageUrl,
                removeBg: document.getElementById('sell-removebg-toggle').checked
            });
        } else {
            btnSil.classList.add('bg-obsidian', 'text-alabaster');
            btnSil.classList.remove('bg-linen', 'text-obsidian');
            btnExt.classList.add('bg-linen', 'text-obsidian');
            btnExt.classList.remove('bg-obsidian', 'text-alabaster');

            proceduralInstance = new GilldThreeViewer('seller-3d-canvas', {
                modelType: 'procedural',
                silhouette: document.getElementById('form-silhouette').value,
                baseColor: document.getElementById('detected-color-chip').style.backgroundColor || '#141312',
                hardware: 'Champagne Gold'
            });
        }
    }

    function handleSilhouetteChange(val) {
        if (currentPreviewMode === 'silhouette' && proceduralInstance) {
            proceduralInstance.loadBag(val);
        }
    }
</script>

@endsection
