@extends('layouts.app')

@section('title', ($product['title'] ?? 'Sculptural Bag') . ' — GILLD Atelier')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <!-- Breadcrumb -->
    <nav class="flex items-center space-x-3 text-[10px] sm:text-xs uppercase tracking-editorial text-stone/60 mb-6 sm:mb-8">
        <a href="/" class="hover:text-obsidian">Home</a>
        <span>/</span>
        <a href="/catalog" class="hover:text-obsidian">Curation</a>
        <span>/</span>
        <span class="text-obsidian font-medium truncate">{{ $product['title'] ?? 'Piece' }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 sm:gap-12 items-start">
        
        <!-- Left: Pure Luxury Spatial 3D Stage (7 Columns) -->
        <div class="lg:col-span-7 min-w-0 bg-white border border-stone/10 p-4 sm:p-8 shadow-sm">
            
            <div class="flex justify-between items-center mb-4 pb-4 border-b border-stone/10 text-[10px] sm:text-[11px] uppercase tracking-editorial">
                <div class="flex items-center space-x-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-gilt"></span>
                    <span class="font-medium text-obsidian">{{ !empty($product['threed_config']['model_url']) ? 'True 360° 3D Model' : '3D Spatial Studio' }}</span>
                </div>
                <span class="text-stone/50">Drag to Tilt · Zoom</span>
            </div>

            <!-- Unobstructed 3D Viewport (Zero Overlapping Buttons) -->
            <div id="product-3d-stage" class="relative w-full h-[360px] sm:h-[520px] overflow-hidden transition-all duration-500" style="background: linear-gradient(to bottom, #F7F6F2, #EEECE6);">
                <div id="product-3d-canvas" class="w-full h-full cursor-grab active:cursor-grabbing"></div>
            </div>

            <!-- Quiet Hairline Studio Control Bar Below Stage -->
            <div class="mt-4 sm:mt-5 pt-4 sm:pt-5 border-t border-stone/10 flex flex-col sm:flex-row sm:flex-wrap sm:items-center sm:justify-between gap-3 sm:gap-4 text-[10px] sm:text-[11px] uppercase tracking-[0.1em] sm:tracking-editorial">
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-stone/50 mr-1">Atmosphere:</span>
                    <button onclick="setStudioLight('daylight', this)" class="light-btn whitespace-nowrap px-2.5 sm:px-3 py-1.5 bg-obsidian text-alabaster transition-colors">Daylight</button>
                    <button onclick="setStudioLight('golden', this)" class="light-btn whitespace-nowrap px-2.5 sm:px-3 py-1.5 border border-stone/20 text-stone/80 hover:border-obsidian transition-colors">Golden Hour</button>
                    <button onclick="setStudioLight('noir', this)" class="light-btn whitespace-nowrap px-2.5 sm:px-3 py-1.5 border border-stone/20 text-stone/80 hover:border-obsidian transition-colors">Darkroom</button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button id="autorotate-btn" onclick="toggleViewerRotation()" class="whitespace-nowrap px-2.5 sm:px-3 py-1.5 border border-stone/20 text-stone/80 hover:border-obsidian transition-colors">
                        Auto-Sway: ON
                    </button>
                    <button onclick="resetViewerAngle()" class="whitespace-nowrap px-2.5 sm:px-3 py-1.5 border border-stone/20 text-stone/80 hover:border-obsidian transition-colors">
                        Reset View
                    </button>
                </div>
            </div>

            <!-- Dimensions Calipers Readout -->
            <div class="grid grid-cols-3 gap-2 sm:gap-4 mt-5 sm:mt-6 pt-5 sm:pt-6 border-t border-stone/10 text-center text-xs uppercase tracking-editorial">
                <div class="bg-linen/60 p-2.5 sm:p-3.5">
                    <span class="text-stone/50 block text-[10px]">Width</span>
                    <span class="font-serif text-base sm:text-lg text-obsidian mt-0.5 block">{{ $product['threed_config']['dimensions_cm']['width'] ?? '28.0' }} cm</span>
                </div>
                <div class="bg-linen/60 p-2.5 sm:p-3.5">
                    <span class="text-stone/50 block text-[10px]">Height</span>
                    <span class="font-serif text-base sm:text-lg text-obsidian mt-0.5 block">{{ $product['threed_config']['dimensions_cm']['height'] ?? '19.5' }} cm</span>
                </div>
                <div class="bg-linen/60 p-2.5 sm:p-3.5">
                    <span class="text-stone/50 block text-[10px]">Depth</span>
                    <span class="font-serif text-base sm:text-lg text-obsidian mt-0.5 block">{{ $product['threed_config']['dimensions_cm']['depth'] ?? '8.0' }} cm</span>
                </div>
            </div>

        </div>

        <!-- Right: Editorial Product Details & Purchase Controls (5 Columns) -->
        <div class="lg:col-span-5 min-w-0 space-y-8">
            
            <div class="border-b border-stone/10 pb-6">
                <div class="flex justify-between items-center mb-3">
                    <span class="text-[11px] uppercase tracking-editorial text-gilt font-semibold">{{ $product['brand'] ?? 'GILLD' }} · {{ $product['category'] ?? 'Atelier Edition' }}</span>
                    <span class="text-[10px] uppercase tracking-editorial px-2.5 py-1 bg-linen text-stone/80 border border-stone/15">
                        {{ $product['condition'] ?? 'Pristine Atelier' }}
                    </span>
                </div>
                <h1 class="font-serif text-4xl sm:text-5xl text-obsidian uppercase leading-[1.05]">{{ $product['title'] ?? 'The Arcadian Crescent' }}</h1>
                <p class="text-xs text-stone/60 uppercase tracking-editorial mt-2">{{ $product['subtitle'] ?? 'Sculptural Leatherwork' }}</p>

                <div class="mt-5 flex items-baseline space-x-4">
                    <span class="font-serif text-3xl font-normal text-obsidian">${{ number_format($product['price'] ?? 1450, 2) }}</span>
                    <span class="text-[11px] text-stone/50 uppercase tracking-editorial">Insured Courier Included</span>
                </div>
            </div>

            <div class="text-sm text-stone/80 leading-relaxed font-light space-y-4">
                <p>{{ $product['description'] ?? 'Constructed from a single continuous swathe of French box calf leather.' }}</p>
                <div class="bg-white border border-stone/10 p-5 space-y-2">
                    <span class="text-[10px] uppercase tracking-editorial text-gilt font-semibold block">Craftsmanship Dossier</span>
                    <p class="text-xs text-stone/75 leading-relaxed">{{ $product['craftsmanship_notes'] ?? 'Hand-stitched in Florence with beeswaxed linen thread.' }}</p>
                </div>
            </div>

            <div class="border-t border-b border-stone/10 py-5 space-y-3 text-xs">
                <div class="flex justify-between">
                    <span class="uppercase tracking-editorial text-stone/50">Hardware Casting</span>
                    <span class="text-obsidian font-medium">{{ $product['threed_config']['hardware'] ?? 'Champagne Gold' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="uppercase tracking-editorial text-stone/50">Provenance Origin</span>
                    <span class="text-obsidian font-medium">{{ $product['origin'] ?? 'Atelier Florence, Italy' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="uppercase tracking-editorial text-stone/50">Archive Serial</span>
                    <span class="text-obsidian font-mono text-[11px]">GILLD-{{ strtoupper(substr($product['id'] ?? 'ARC', -6)) }}</span>
                </div>
            </div>

            <div class="space-y-3 pt-2">
                <button onclick='addToCart({ id: "{{ $product["id"] }}", title: "{{ $product["title"] }}", price: {{ $product["price"] ?? 1450 }}, image_url: "{{ $product["image_url"] }}", material: "{{ $product["materials"][0]["name"] ?? "Box Calfskin" }}", hardware: "{{ $product["threed_config"]["hardware"] ?? "Champagne Gold" }}" })' class="w-full py-4 bg-obsidian text-alabaster uppercase tracking-editorial text-xs font-semibold hover:bg-gilt hover:text-obsidian transition-colors shadow-lg">
                    Acquire Piece · Add to Bag
                </button>
                <a href="/sell" class="block text-center py-3.5 border border-stone/20 uppercase tracking-editorial text-xs hover:border-obsidian transition-colors text-stone/80">
                    Consign a Similar Piece &rarr;
                </a>
            </div>

        </div>

    </div>
</div>

<!-- 3D Studio Scripts -->
<script>
    let viewerInstance = null;

    document.addEventListener('DOMContentLoaded', () => {
        viewerInstance = new GilldThreeViewer('product-3d-canvas', {
            imageUrl: @json($product['image_url'] ?? '/assets/images/bags/arcadian-crescent.png'),
            modelUrl: @json($product['threed_config']['model_url'] ?? null),
            modelType: @json($product['threed_config']['model_type'] ?? 'spatial_3d'),
            silhouette: '{{ $product["threed_config"]["silhouette"] ?? "crescent" }}',
            hardware: '{{ $product["threed_config"]["hardware"] ?? "Champagne Gold" }}',
            removeBg: {{ ($product['threed_config']['remove_bg'] ?? true) ? 'true' : 'false' }},
            autoRotate: true
        });
    });

    function setStudioLight(preset, btn) {
        if (!viewerInstance) return;
        viewerInstance.setStudioEnvironment(preset);
        document.querySelectorAll('.light-btn').forEach(b => {
            b.classList.remove('bg-obsidian', 'text-alabaster');
            b.classList.add('border', 'border-stone/20', 'text-stone/80');
        });
        if (btn) {
            btn.classList.add('bg-obsidian', 'text-alabaster');
            btn.classList.remove('border', 'border-stone/20', 'text-stone/80');
        }
    }

    function toggleViewerRotation() {
        if (!viewerInstance) return;
        const isActive = viewerInstance.toggleAutoRotate();
        document.getElementById('autorotate-btn').innerText = 'Auto-Sway: ' + (isActive ? 'ON' : 'OFF');
    }

    function resetViewerAngle() {
        if (viewerInstance) viewerInstance.resetView();
    }
</script>

@endsection
