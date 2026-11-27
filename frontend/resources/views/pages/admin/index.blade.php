@extends('layouts.admin')

@section('title', 'Curation Control — GILLD Admin')
@section('page_title', 'Product Listing Control')

@section('content')

<!-- Metrics Overview Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-noir p-6 border border-white/10">
        <span class="text-[10px] uppercase tracking-editorial text-gilt block mb-1">Active Inventory Value</span>
        <span class="font-serif text-3xl text-alabaster">${{ number_format($metrics['total_inventory_value'] ?? 7550, 2) }}</span>
        <span class="text-[11px] text-white/40 block mt-2">Sum of available pieces</span>
    </div>

    <div class="bg-noir p-6 border border-white/10">
        <span class="text-[10px] uppercase tracking-editorial text-emerald-400 block mb-1">3D Showcases Active</span>
        <span class="font-serif text-3xl text-alabaster">{{ $metrics['threed_showcases_active'] ?? 5 }}</span>
        <span class="text-[11px] text-white/40 block mt-2">WebGL interactive models</span>
    </div>

    <div class="bg-noir p-6 border border-white/10">
        <span class="text-[10px] uppercase tracking-editorial text-white/60 block mb-1">Total Catalog Pieces</span>
        <span class="font-serif text-3xl text-alabaster">{{ $metrics['total_products'] ?? 5 }}</span>
        <span class="text-[11px] text-white/40 block mt-2">Active in repository</span>
    </div>

    <div class="bg-noir p-6 border border-white/10">
        <span class="text-[10px] uppercase tracking-editorial text-gilt block mb-1">Seller Consignments</span>
        <span class="font-serif text-3xl text-alabaster">{{ $metrics['seller_submissions'] ?? 0 }}</span>
        <span class="text-[11px] text-white/40 block mt-2">Incoming submissions</span>
    </div>
</div>

<!-- Listings Management Section -->
<div class="bg-noir border border-white/10 shadow-xl overflow-hidden">
    <div class="p-6 border-b border-white/10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="font-serif text-2xl text-alabaster uppercase">Curated Bag Listings</h2>
            <p class="text-xs text-white/60 mt-0.5">Control product availability, 3D parameters, and pricing.</p>
        </div>
        <a href="/admin/create" class="px-5 py-2.5 bg-gilt text-obsidian uppercase tracking-editorial text-xs font-semibold hover:bg-gilt-hover transition-colors">
            + New 3D Listing
        </a>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-white/5 uppercase tracking-editorial text-[10px] text-white/60 border-b border-white/10">
                <tr>
                    <th class="py-4 px-6">Piece / Silhouette</th>
                    <th class="py-4 px-6">Category</th>
                    <th class="py-4 px-6">Price</th>
                    <th class="py-4 px-6">3D Model</th>
                    <th class="py-4 px-6">Status Control</th>
                    <th class="py-4 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-white/5 text-white/80">
                @forelse($products as $item)
                <tr class="hover:bg-white/[0.02] transition-colors">
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-4">
                            <img src="{{ $item['image_url'] ?? 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=1200&q=85' }}" 
                                 alt="{{ $item['title'] }}" 
                                 class="w-12 h-14 object-cover bg-stone rounded-sm border border-white/10" />
                            <div>
                                <h4 class="font-serif text-base text-alabaster font-normal">{{ $item['title'] }}</h4>
                                <span class="text-[10px] text-gilt font-mono uppercase tracking-editorial">
                                    {{ $item['id'] }} · {{ $item['threed_config']['silhouette'] ?? 'crescent' }}
                                </span>
                            </div>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <span class="px-2 py-0.5 bg-white/5 border border-white/10 text-[10px] uppercase tracking-editorial">
                            {{ $item['category'] ?? 'Shoulder' }}
                        </span>
                    </td>
                    <td class="py-4 px-6 font-serif text-base text-alabaster">
                        ${{ number_format($item['price'] ?? 1450, 2) }}
                    </td>
                    <td class="py-4 px-6">
                        <div class="flex items-center space-x-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span class="text-[11px] text-white/80 uppercase tracking-editorial">
                                {{ ucfirst($item['threed_config']['silhouette'] ?? 'Procedural') }}
                            </span>
                        </div>
                    </td>
                    <td class="py-4 px-6">
                        <select onchange="updateProductStatus('{{ $item['id'] }}', this.value)" class="bg-espresso border border-white/20 text-[11px] uppercase tracking-editorial px-2.5 py-1 text-white focus:outline-none focus:border-gilt">
                            <option value="available" {{ ($item['status'] ?? '') === 'available' ? 'selected' : '' }}>Available</option>
                            <option value="reserved" {{ ($item['status'] ?? '') === 'reserved' ? 'selected' : '' }}>Reserved</option>
                            <option value="sold" {{ ($item['status'] ?? '') === 'sold' ? 'selected' : '' }}>Sold</option>
                            <option value="draft" {{ ($item['status'] ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                    </td>
                    <td class="py-4 px-6 text-right space-x-3">
                        <button onclick='open3DAdminModal(@json($item["title"]), @json($item["threed_config"]["silhouette"] ?? "crescent"), @json($item["threed_config"]["base_color"] ?? "#141312"), @json($item["threed_config"]["hardware"] ?? "Champagne Gold"), @json($item["image_url"] ?? ""), @json($item["threed_config"]["model_url"] ?? null), {{ ($item["threed_config"]["remove_bg"] ?? true) ? "true" : "false" }})' class="text-gilt hover:text-white transition-colors uppercase tracking-editorial text-[10px]">
                            Inspect 3D
                        </button>
                        <a href="/product/{{ $item['id'] }}" target="_blank" class="text-white/60 hover:text-white transition-colors uppercase tracking-editorial text-[10px]">
                            View Store
                        </a>
                        <button onclick="deleteProductListing('{{ $item['id'] }}')" class="text-rose-400 hover:text-rose-300 transition-colors uppercase tracking-editorial text-[10px]">
                            Delete
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-12 text-center text-white/40 font-serif text-lg">
                        No product listings found in database.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Admin 3D Inspection Modal -->
<div id="admin-3d-modal" class="fixed inset-0 bg-black/80 backdrop-blur-md z-50 flex items-center justify-center p-6 opacity-0 pointer-events-none transition-opacity duration-300">
    <div class="bg-noir border border-white/20 w-full max-w-3xl overflow-hidden shadow-2xl flex flex-col">
        <div class="p-6 border-b border-white/10 flex justify-between items-center bg-espresso">
            <div>
                <h3 id="modal-bag-title" class="font-serif text-2xl text-alabaster uppercase">Piece 3D View</h3>
                <span id="modal-bag-sil" class="text-[10px] uppercase tracking-editorial text-gilt">Silhouette</span>
            </div>
            <button onclick="close3DAdminModal()" class="text-white/60 hover:text-white text-2xl">&times;</button>
        </div>
        
        <div class="w-full h-[450px] relative bg-gradient-to-b from-[#181615] to-[#0E0D0C]">
            <div id="admin-modal-canvas" class="w-full h-full cursor-grab active:cursor-grabbing"></div>
            <div class="absolute bottom-4 left-4 text-[10px] uppercase tracking-editorial text-white/50">
                Full 360° Orbit & Lighting Inspection
            </div>
        </div>

        <div class="p-4 border-t border-white/10 flex justify-end">
            <button onclick="close3DAdminModal()" class="px-6 py-2 bg-white/10 text-white uppercase tracking-editorial text-xs hover:bg-white/20 transition-colors">
                Close Inspector
            </button>
        </div>
    </div>
</div>

<!-- Admin Control Scripts -->
<script>
    let modalViewerInstance = null;

    function updateProductStatus(id, newStatus) {
        fetch('/api/admin/toggle-status/' + id + '?new_status=' + newStatus, {
            method: 'POST'
        })
        .then(res => res.json())
        .then(() => {
            if (window.GilldNotify) {
                window.GilldNotify.toast({
                    title: 'Status Updated',
                    message: `Piece ${id} marked as ${newStatus.toUpperCase()}.`,
                    type: 'success'
                });
            }
        });
    }

    async function deleteProductListing(id) {
        const ok = window.GilldNotify
            ? await window.GilldNotify.confirm({
                title: 'Remove Archive Listing',
                message: `Are you sure you want to remove piece ${id} from the GILLD catalogue?`,
                confirmLabel: 'Remove Piece',
                cancelLabel: 'Keep Listing',
                danger: true
            })
            : true;
        if (!ok) return;

        await fetch('/api/products/' + id, { method: 'DELETE' });
        if (window.GilldNotify) {
            window.GilldNotify.toast({
                title: 'Listing Removed',
                message: `Piece ${id} removed from catalogue.`,
                type: 'info'
            });
        }
        window.location.reload();
    }

    async function checkSupabaseHeartbeat() {
        const txt = document.getElementById('keepalive-status-text');
        const dot = document.getElementById('keepalive-dot');
        try {
            const res = await fetch('/api/keepalive?source=admin_dashboard');
            const data = await res.json();
            if (data.status === 'alive') {
                if (dot) dot.className = 'w-2 h-2 rounded-full bg-emerald-400 animate-pulse';
                if (txt) txt.innerText = `Active · Pings: ${data.ping_count || 1} (${data.db_mode === 'keep_alive_pings_table' ? 'DB Sync' : 'Auth+REST'})`;
            } else {
                if (dot) dot.className = 'w-2 h-2 rounded-full bg-amber-400';
                if (txt) txt.innerText = 'Degraded — check Supabase keys';
            }
        } catch (e) {}
    }

    async function pingSupabaseKeepalive() {
        const res = await fetch('/api/keepalive?source=admin_manual');
        const data = await res.json();
        checkSupabaseHeartbeat();
        if (window.GilldNotify) {
            window.GilldNotify.toast({
                title: data.status === 'alive' ? 'Supabase Heartbeat Confirmed' : 'Supabase Notice',
                message: `Auth: ${data.supabase_auth_status} · DB: ${data.supabase_db_status} · Count: ${data.ping_count}`,
                type: data.status === 'alive' ? 'success' : 'error'
            });
        }
    }

    document.addEventListener('DOMContentLoaded', checkSupabaseHeartbeat);

    function open3DAdminModal(title, silhouette, color, hw, imageUrl, modelUrl = null, removeBg = true) {
        const modal = document.getElementById('admin-3d-modal');
        document.getElementById('modal-bag-title').innerText = title;
        document.getElementById('modal-bag-sil').innerText = (modelUrl ? 'True 360° GLB Model' : '3D Spatial Studio') + ' · Silhouette: ' + silhouette.toUpperCase();
        
        modal.classList.remove('opacity-0', 'pointer-events-none');

        setTimeout(() => {
            modalViewerInstance = new GilldThreeViewer('admin-modal-canvas', {
                imageUrl: imageUrl || null,
                modelUrl: modelUrl || null,
                modelType: modelUrl ? 'glb' : (imageUrl ? 'spatial_3d' : 'procedural'),
                silhouette: silhouette,
                baseColor: color,
                hardware: hw,
                removeBg: removeBg,
                autoRotate: true
            });
        }, 100);
    }

    function close3DAdminModal() {
        const modal = document.getElementById('admin-3d-modal');
        modal.classList.add('opacity-0', 'pointer-events-none');
    }
</script>

@endsection
