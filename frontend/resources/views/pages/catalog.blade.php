@extends('layouts.app')

@section('title', 'Curation Archives — GILLD Maison')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <!-- Header -->
    <div class="border-b border-stone/10 pb-8 mb-10 flex flex-col md:flex-row justify-between items-start md:items-end">
        <div>
            <span class="text-[11px] uppercase tracking-editorial text-gilt font-semibold">Atelier Portfolio</span>
            <h1 class="font-serif text-4xl sm:text-6xl text-obsidian uppercase mt-2">Curation Archive</h1>
        </div>
        <p class="text-xs text-stone/60 max-w-sm mt-4 md:mt-0 font-light">
            Each creation is registered with full WebGL 3D inspection parameters and Florentine workshop certificate.
        </p>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-6 border border-stone/10 mb-12 flex flex-wrap items-center justify-between gap-6 shadow-sm">
        <!-- Categories -->
        <div class="flex flex-wrap items-center gap-2 text-xs uppercase tracking-editorial">
            <span class="text-stone/50 mr-2 text-[10px]">Silhouette:</span>
            <a href="/catalog" class="px-3 py-1.5 {{ empty($filters['category']) ? 'bg-obsidian text-alabaster' : 'bg-linen text-stone/80 hover:text-obsidian' }} transition-colors">
                All Pieces
            </a>
            <a href="/catalog?category=Shoulder" class="px-3 py-1.5 {{ ($filters['category'] ?? '') === 'Shoulder' ? 'bg-obsidian text-alabaster' : 'bg-linen text-stone/80 hover:text-obsidian' }} transition-colors">
                Shoulder
            </a>
            <a href="/catalog?category=Tote" class="px-3 py-1.5 {{ ($filters['category'] ?? '') === 'Tote' ? 'bg-obsidian text-alabaster' : 'bg-linen text-stone/80 hover:text-obsidian' }} transition-colors">
                Tote
            </a>
            <a href="/catalog?category=Crossbody" class="px-3 py-1.5 {{ ($filters['category'] ?? '') === 'Crossbody' ? 'bg-obsidian text-alabaster' : 'bg-linen text-stone/80 hover:text-obsidian' }} transition-colors">
                Crossbody
            </a>
            <a href="/catalog?category=Clutch" class="px-3 py-1.5 {{ ($filters['category'] ?? '') === 'Clutch' ? 'bg-obsidian text-alabaster' : 'bg-linen text-stone/80 hover:text-obsidian' }} transition-colors">
                Clutch
            </a>
        </div>

        <!-- Quick 3D Indicator Badge -->
        <div class="flex items-center space-x-2 text-xs uppercase tracking-editorial text-stone/70">
            <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
            <span>3D Interactive Flow Enabled</span>
        </div>
    </div>

    <!-- Product Grid (2 columns on mobile, 3 on desktop) -->
    <div class="grid grid-cols-2 md:grid-cols-3 gap-3.5 sm:gap-6 md:gap-10">
        @forelse($products as $item)
        <div class="group flex flex-col bg-white border border-stone/10 hover:border-gilt/60 transition-all duration-500 overflow-hidden shadow-sm">
            
            <div class="relative aspect-[4/5] bg-linen overflow-hidden">
                <img src="{{ $item['image_url'] ?? '/assets/images/bags/arcadian-crescent.png' }}" 
                     alt="{{ $item['title'] }}" 
                     class="w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700 ease-out" />
                
                <div class="absolute top-2 left-2 sm:top-4 sm:left-4 bg-obsidian/80 backdrop-blur-sm text-alabaster text-[8px] sm:text-[10px] tracking-editorial uppercase px-1.5 py-0.5 sm:px-2.5 sm:py-1">
                    {{ $item['category'] ?? 'Piece' }}
                </div>

                <a href="/product/{{ $item['id'] }}" class="absolute inset-0 bg-obsidian/40 backdrop-blur-[2px] opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center p-4 sm:p-6 text-center">
                    <span class="px-3 py-2 sm:px-6 sm:py-3 bg-alabaster text-obsidian uppercase tracking-editorial text-[10px] sm:text-xs font-semibold hover:bg-gilt transition-colors">
                        Launch 3D &rarr;
                    </span>
                </a>
            </div>

            <div class="p-3 sm:p-6 flex-1 flex flex-col justify-between">
                <div>
                    <div class="flex justify-between items-baseline mb-1">
                        <span class="text-[9px] sm:text-[10px] uppercase tracking-editorial text-stone/60">{{ $item['brand'] ?? 'GILLD' }}</span>
                        <span class="hidden sm:inline-block text-[10px] uppercase tracking-editorial text-emerald-800 bg-emerald-50 px-2 py-0.5">{{ $item['condition'] ?? 'Pristine' }}</span>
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
        <div class="col-span-2 md:col-span-3 text-center py-24 text-stone/60">
            <p class="font-serif text-2xl">No pieces matched your selected filter.</p>
            <a href="/catalog" class="mt-4 inline-block px-6 py-2.5 bg-obsidian text-alabaster uppercase tracking-editorial text-xs">
                Clear Filters
            </a>
        </div>
        @endforelse
    </div>
</div>

@endsection
