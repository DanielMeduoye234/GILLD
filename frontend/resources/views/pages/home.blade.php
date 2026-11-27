@extends('layouts.app')

@section('title', 'GILLD — Maison de Maroquinerie et Sculptures Portables')

@section('content')

<!-- Hero Section with Interactive 3D Flow -->
<section class="relative min-h-[82vh] md:min-h-[92vh] flex flex-col justify-between overflow-hidden border-b border-stone/10 bg-gradient-to-b from-alabaster via-alabaster to-linen/60">
    
    <!-- Top Editorial Header & Tagline -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-8 sm:pt-12 text-center w-full z-10">
        <span class="inline-block text-[9px] sm:text-[11px] uppercase tracking-[0.28em] sm:tracking-[0.35em] text-stone/80 mb-2 sm:mb-3 border-b border-gilt/40 pb-1">
            Maison de Maroquinerie Florence · Paris · New York
        </span>
        <h1 class="font-serif text-4xl sm:text-7xl lg:text-8xl tracking-tight text-obsidian font-normal uppercase leading-[0.95]">
            Sculptural <br class="hidden sm:inline" />
            <span class="italic font-light">Maroquinerie</span>
        </h1>
        <p class="max-w-xl mx-auto mt-3 sm:mt-4 text-xs sm:text-sm text-stone/70 tracking-wide font-light">
            Wearable architectural forms crafted from full-grain French box calf. Manipulate our iconic silhouettes in zero-gravity 3D flow.
        </p>
    </div>

    <!-- Center Interactive 3D Flow Canvas -->
    <div id="flow-section" class="relative w-full h-[360px] sm:h-[520px] md:h-[560px] my-auto flex items-center justify-center">
        <!-- 3D Canvas Mount Point -->
        <div id="three-flow-canvas" class="w-full h-full cursor-grab active:cursor-grabbing"></div>

        <!-- Floating 3D Interaction Badge -->
        <div class="absolute bottom-4 sm:bottom-6 left-6 pointer-events-none hidden sm:flex items-center space-x-2 text-[11px] uppercase tracking-editorial text-stone/60">
            <svg class="w-4 h-4 animate-spin text-gilt" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
            <span>Interactive 3D Flow · Drag to Orbit · Click to Inspect</span>
        </div>

        <!-- Floating Quick Curation Action -->
        <div class="absolute bottom-3 right-4 sm:bottom-6 sm:right-6 z-20">
            <a id="current-bag-link" href="/product/gilld-arcadian-crescent" class="px-4 py-2 sm:px-6 sm:py-3 bg-obsidian text-alabaster uppercase tracking-editorial text-[10px] sm:text-xs font-semibold hover:bg-gilt hover:text-obsidian transition-colors shadow-lg flex items-center space-x-2">
                <span>Inspect Piece</span>
                <span class="text-gilt">&rarr;</span>
            </a>
        </div>
    </div>

    <!-- 3D Flow Controls Bar -->
    <div class="w-full bg-alabaster/85 backdrop-blur-md border-t border-stone/10 py-4 sm:py-5 px-4 sm:px-6 z-20">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center justify-between gap-3.5 sm:gap-4">
            
            <!-- Product / Silhouette Selector Pills -->
            <div id="flow-product-pills" class="flex overflow-x-auto sm:flex-wrap justify-start sm:justify-center gap-2 pb-1 sm:pb-0 w-full lg:w-auto text-[10px] sm:text-xs uppercase tracking-editorial">
                @forelse(collect($featuredProducts)->take(5) as $idx => $fp)
                <button onclick="switchFlowProduct('{{ $fp['id'] }}', '{{ $fp['threed_config']['silhouette'] ?? 'crescent' }}', '{{ $fp['image_url'] }}', this, '{{ $fp['threed_config']['model_url'] ?? '' }}', {{ ($fp['threed_config']['remove_bg'] ?? true) ? 'true' : 'false' }})" class="silhouette-btn whitespace-nowrap flex-shrink-0 px-3 sm:px-4 py-1.5 sm:py-2 border transition-all {{ $idx === 0 ? 'bg-obsidian text-alabaster border-obsidian' : 'bg-transparent text-obsidian border-stone/20 hover:border-obsidian' }}">
                    {{ preg_replace('/^The\s+/i', '', $fp['title']) }}
                </button>
                @empty
                <button onclick="switchFlowProduct('gilld-arcadian-crescent', 'crescent', '/assets/images/bags/arcadian-crescent.png', this)" class="silhouette-btn whitespace-nowrap flex-shrink-0 px-3 sm:px-4 py-1.5 sm:py-2 bg-obsidian text-alabaster border border-obsidian transition-all">
                    Arcadian Crescent
                </button>
                @endforelse
            </div>

            <!-- Studio Atmosphere & Preview Upload -->
            <div class="flex flex-wrap items-center justify-center gap-4 text-xs uppercase tracking-editorial">
                <div class="flex items-center space-x-1">
                    <span class="text-stone/60 text-[10px] mr-1">Atmosphere:</span>
                    <button onclick="setFlowLight('daylight', this)" class="flow-light-btn px-2.5 py-1 bg-obsidian text-alabaster text-[10px] transition-colors">Daylight</button>
                    <button onclick="setFlowLight('golden', this)" class="flow-light-btn px-2.5 py-1 border border-stone/20 text-stone/80 hover:border-obsidian text-[10px] transition-colors">Golden</button>
                    <button onclick="setFlowLight('noir', this)" class="flow-light-btn px-2.5 py-1 border border-stone/20 text-stone/80 hover:border-obsidian text-[10px] transition-colors">Noir</button>
                </div>

                <label class="cursor-pointer px-3.5 py-1.5 border border-gilt bg-gilt/10 text-obsidian hover:bg-gilt transition-colors text-[10px] font-semibold">
                    <span>+ Preview Your Bag in 3D</span>
                    <input type="file" accept="image/*" class="hidden" onchange="uploadHeroPhotoTo3D(event)" />
                </label>
            </div>

        </div>
    </div>
</section>

<!-- Curated Editions Grid -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-24">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-8 sm:mb-16 border-b border-stone/10 pb-5 sm:pb-6">
        <div>
            <span class="text-[10px] sm:text-[11px] uppercase tracking-editorial text-gilt font-semibold">Available Works</span>
            <h2 class="font-serif text-3xl sm:text-5xl mt-1.5 sm:mt-2 text-obsidian uppercase">Curated Editions</h2>
        </div>
        <p class="text-xs text-stone/70 max-w-sm mt-3 md:mt-0 font-light">
            Each creation is cataloged with an interactive 3D model, serial archive certificate, and leather provenance.
        </p>
    </div>

    <!-- Products Grid (2 columns on mobile, 3 on desktop) -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3.5 sm:gap-6 md:gap-10">
        @forelse($featuredProducts as $item)
        <div class="group flex flex-col bg-white border border-stone/10 hover:border-gilt/60 transition-all duration-500 overflow-hidden shadow-sm">
            
            <!-- Image & 3D Interactive trigger -->
            <div class="relative aspect-[4/5] bg-linen overflow-hidden">
                <img src="{{ $item['image_url'] ?? '/assets/images/bags/arcadian-crescent.png' }}" 
                     alt="{{ $item['title'] }}" 
                     class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700 ease-out" />
                
                <!-- 3D Badge -->
                <div class="absolute top-2 left-2 sm:top-4 sm:left-4 bg-obsidian/80 backdrop-blur-sm text-alabaster text-[8px] sm:text-[10px] tracking-editorial uppercase px-1.5 py-0.5 sm:px-2.5 sm:py-1 flex items-center space-x-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-gilt"></span>
                    <span>3D Studio</span>
                </div>

                <!-- Hover Quick Inspect Link -->
                <a href="/product/{{ $item['id'] }}" class="absolute inset-0 bg-obsidian/40 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-4 sm:p-6 text-center">
                    <span class="px-3 py-2 sm:px-6 sm:py-3 bg-alabaster text-obsidian uppercase tracking-editorial text-[10px] sm:text-xs font-semibold hover:bg-gilt transition-colors">
                        Inspect 3D &rarr;
                    </span>
                </a>
            </div>

            <!-- Details -->
            <div class="p-3 sm:p-6 flex-1 flex flex-col justify-between bg-white">
                <div>
                    <div class="flex justify-between items-baseline mb-1">
                        <span class="text-[9px] sm:text-[10px] uppercase tracking-editorial text-stone/60">{{ $item['category'] ?? 'Shoulder' }}</span>
                        <span class="hidden sm:inline-block text-[10px] uppercase tracking-editorial text-emerald-800 bg-emerald-50 px-2 py-0.5">{{ $item['condition'] ?? 'Pristine Atelier' }}</span>
                    </div>
                    <h3 class="font-serif text-base sm:text-2xl leading-snug text-obsidian group-hover:text-gilt transition-colors line-clamp-1 sm:line-clamp-none">
                        <a href="/product/{{ $item['id'] }}">{{ $item['title'] }}</a>
                    </h3>
                    <p class="hidden sm:block text-xs text-stone/60 line-clamp-2 mt-2 font-light">
                        {{ $item['description'] ?? 'Sculptural leatherwork hand-stitched by Florentine master artisans.' }}
                    </p>
                </div>

                <div class="mt-3 sm:mt-6 pt-2.5 sm:pt-4 border-t border-stone/10 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-1.5">
                    <span class="font-serif text-sm sm:text-xl font-normal text-obsidian">${{ number_format($item['price'] ?? 1450, 2) }}</span>
                    <button onclick='addToCart({ id: "{{ $item["id"] }}", title: "{{ $item["title"] }}", price: {{ $item["price"] ?? 1450 }}, image_url: "{{ $item["image_url"] }}" })' class="text-left sm:text-right text-[10px] sm:text-xs uppercase tracking-editorial text-stone hover:text-gilt font-medium transition-colors">
                        + Add to Bag
                    </button>
                </div>
            </div>

        </div>
        @empty
        <div class="col-span-2 md:col-span-3 text-center py-16 text-stone/60">
            <p class="font-serif text-xl">Catalogue archives loading...</p>
        </div>
        @endforelse
    </div>
</section>

<!-- Consignment & Seller Callout Banner -->
<section class="bg-noir text-alabaster border-y border-white/10 py-20">
    <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
        <div>
            <span class="text-[11px] uppercase tracking-editorial text-gilt font-semibold">Private Client Consignment</span>
            <h2 class="font-serif text-4xl sm:text-5xl mt-3 uppercase leading-tight">
                Consign Your Bag With <br />
                <span class="italic font-light text-gilt">Instant 3D Simulation</span>
            </h2>
            <p class="text-xs sm:text-sm text-white/70 max-w-lg mt-4 font-light leading-relaxed">
                Offer your rare designer and artisanal leather bags to global connoisseurs. When you upload photos of your piece, our Python 3D engine generates volumetric dimensionality and contour depth maps for buyers to orbit before acquiring.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="/sell" class="px-8 py-3.5 bg-gilt text-obsidian uppercase tracking-editorial text-xs font-semibold hover:bg-gilt-hover transition-colors">
                    Consign a Bag &rarr;
                </a>
                <a href="/admin" class="px-6 py-3.5 border border-white/20 uppercase tracking-editorial text-xs hover:border-gilt hover:text-gilt transition-colors">
                    Admin Inventory Portal
                </a>
            </div>
        </div>

        <div class="border border-white/10 p-8 bg-espresso/40 backdrop-blur-sm relative">
            <div class="space-y-6">
                <div class="flex items-start space-x-4">
                    <span class="font-serif text-2xl text-gilt">I</span>
                    <div>
                        <h4 class="font-serif text-lg text-alabaster">Upload 2D Bag Imagery</h4>
                        <p class="text-xs text-white/60 mt-1">Our serverless Python pipeline extracts edge geometry, tone, and silhouette characteristics.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <span class="font-serif text-2xl text-gilt">II</span>
                    <div>
                        <h4 class="font-serif text-lg text-alabaster">Real-time 3D Volumetric Flow</h4>
                        <p class="text-xs text-white/60 mt-1">Interactive WebGL viewer renders realistic leather roughness and hardware specular shine.</p>
                    </div>
                </div>
                <div class="flex items-start space-x-4">
                    <span class="font-serif text-2xl text-gilt">III</span>
                    <div>
                        <h4 class="font-serif text-lg text-alabaster">Atelier Authentication & Payout</h4>
                        <p class="text-xs text-white/60 mt-1">Direct wire payout upon successful placement into our private client archives.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Craft Manifesto Section -->
<section id="craft-manifesto" class="max-w-7xl mx-auto px-6 py-24">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center md:text-left">
        <div class="space-y-3">
            <span class="text-xs uppercase tracking-editorial text-gilt font-semibold">01 · Material Selection</span>
            <h3 class="font-serif text-2xl">French Box Calfskin</h3>
            <p class="text-xs text-stone/70 leading-relaxed font-light">
                Vegetable-tanned and drum-dyed for 45 days. Aged naturally to form a rich, enduring patina without artificial polyurethane topcoats.
            </p>
        </div>

        <div class="space-y-3">
            <span class="text-xs uppercase tracking-editorial text-gilt font-semibold">02 · Structural Stitching</span>
            <h3 class="font-serif text-2xl">Two-Needle Saddle Stitch</h3>
            <p class="text-xs text-stone/70 leading-relaxed font-light">
                Hand-stitched using beeswaxed linen cord. Each stitch is interlocked diagonally so the seam never unravels, even under heavy tension.
            </p>
        </div>

        <div class="space-y-3">
            <span class="text-xs uppercase tracking-editorial text-gilt font-semibold">03 · Hardware Foundry</span>
            <h3 class="font-serif text-2xl">Cast Brass & Palladium</h3>
            <p class="text-xs text-stone/70 leading-relaxed font-light">
                Hardware pieces are cast in solid brass, then hand-polished with chamois wheels and electroplated with 24k champagne gold or palladium.
            </p>
        </div>
    </div>
</section>

<!-- 3D Flow Controller Script -->
<script>
    let flowInstance = null;

    document.addEventListener('DOMContentLoaded', () => {
        const initialImage = @json($featuredProducts[0]['image_url'] ?? '/assets/images/bags/arcadian-crescent.png');
        const initialModelUrl = @json($featuredProducts[0]['threed_config']['model_url'] ?? null);
        const initialSil = @json($featuredProducts[0]['threed_config']['silhouette'] ?? 'crescent');
        const initialRemoveBg = @json($featuredProducts[0]['threed_config']['remove_bg'] ?? true);

        flowInstance = new GilldThreeFlow('three-flow-canvas', {
            imageUrl: initialImage,
            modelUrl: initialModelUrl,
            initialSilhouette: initialSil,
            removeBg: initialRemoveBg
        });
    });

    function switchFlowProduct(productId, silhouette, imageUrl, btn, modelUrl = '', removeBg = true) {
        if (!flowInstance) return;
        flowInstance.loadProductImage(imageUrl, {
            modelUrl: modelUrl || null,
            silhouette,
            removeBg
        });

        document.querySelectorAll('.silhouette-btn').forEach(b => {
            b.classList.remove('bg-obsidian', 'text-alabaster', 'border-obsidian');
            b.classList.add('bg-transparent', 'text-obsidian', 'border-stone/20');
        });
        if (btn) {
            btn.classList.add('bg-obsidian', 'text-alabaster', 'border-obsidian');
            btn.classList.remove('bg-transparent', 'text-obsidian', 'border-stone/20');
        }

        const link = document.getElementById('current-bag-link');
        if (link && productId) link.href = '/product/' + productId;
    }

    function setFlowLight(preset, btn) {
        if (flowInstance) flowInstance.setStudioEnvironment(preset);
        document.querySelectorAll('.flow-light-btn').forEach(b => {
            b.classList.remove('bg-obsidian', 'text-alabaster');
            b.classList.add('border', 'border-stone/20', 'text-stone/80');
        });
        if (btn) {
            btn.classList.add('bg-obsidian', 'text-alabaster');
            btn.classList.remove('border', 'border-stone/20', 'text-stone/80');
        }
    }

    async function uploadHeroPhotoTo3D(e) {
        const file = e.target.files && e.target.files[0];
        if (!file || !flowInstance) return;
        await flowInstance.loadUploadedFile(file);
    }
</script>

@endsection
