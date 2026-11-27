<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GILLD Atelier — Backoffice Control')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        obsidian: '#0E0D0C',
                        noir: '#151413',
                        espresso: '#1E1C1A',
                        stone: '#2A2724',
                        alabaster: '#FAF8F5',
                        gilt: '#C5A880',
                        'gilt-hover': '#D9BC94',
                        brass: '#D4AF37'
                    },
                    fontFamily: {
                        serif: ['Italiana', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif']
                    },
                    letterSpacing: {
                        'ultra': '0.28em',
                        'editorial': '0.18em'
                    }
                }
            }
        }
    </script>

    <!-- Three.js Library + GLTFLoader -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js"></script>
    <script src="/assets/js/three-bag-generator.js"></script>
    <script src="/assets/js/three-viewer.js"></script>
    <script src="/assets/js/image-to-3d.js"></script>
    <script src="/assets/js/gilld-notify.js"></script>
    <script src="/assets/js/gilld-auth.js"></script>
</head>
<body class="bg-obsidian text-alabaster font-sans antialiased flex min-h-screen">

    <!-- Mobile Sidebar Backdrop -->
    <div id="admin-sidebar-overlay" onclick="toggleAdminSidebar()" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-40 hidden lg:hidden"></div>

    <!-- Admin Sidebar -->
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 bg-noir border-r border-white/10 flex flex-col justify-between p-6 overflow-y-auto">
        <div>
            <!-- Monogram & Logo -->
            <div class="flex items-start justify-between mb-10">
                <a href="/admin" class="flex items-center space-x-3 group">
                    <svg class="w-6 h-6 text-gilt" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="4">
                        <circle cx="50" cy="50" r="42" stroke="#C5A880" stroke-width="2.5" stroke-dasharray="2 3"/>
                        <rect x="28" y="28" width="44" height="44" rx="6" stroke="#FAF8F5" stroke-width="4"/>
                        <path d="M42 50H58M50 42V58" stroke="#C5A880" stroke-width="4"/>
                    </svg>
                    <div>
                        <span class="font-serif text-2xl tracking-ultra uppercase block">GILLD</span>
                        <span class="text-[9px] uppercase tracking-[0.25em] text-gilt block">Backoffice / Admin</span>
                    </div>
                </a>
                <button type="button" onclick="toggleAdminSidebar()" aria-label="Close Sidebar" class="lg:hidden text-white/60 hover:text-alabaster text-2xl leading-none p-1">&times;</button>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-2 text-xs uppercase tracking-editorial font-medium">
                <a href="/admin" class="flex items-center space-x-3 px-3 py-3 rounded hover:bg-white/5 transition-colors {{ request()->is('admin') ? 'bg-white/10 text-gilt' : 'text-white/70' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                    <span>Curation Listings</span>
                </a>
                <a href="/admin/create" class="flex items-center space-x-3 px-3 py-3 rounded hover:bg-white/5 transition-colors {{ request()->is('admin/create') ? 'bg-white/10 text-gilt' : 'text-white/70' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    <span>Add Piece (3D Model)</span>
                </a>
                <a href="/sell" target="_blank" class="flex items-center space-x-3 px-3 py-3 rounded hover:bg-white/5 transition-colors text-white/70">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span>Consignment Portal</span>
                </a>
                <a href="/" target="_blank" class="flex items-center space-x-3 px-3 py-3 rounded hover:bg-white/5 transition-colors text-white/70">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    <span>View Storefront</span>
                </a>
            </nav>
        </div>

        <!-- System & 3D Status -->
        <div class="border-t border-white/10 pt-6 text-[11px] text-white/50 space-y-3">
            <div class="flex items-center space-x-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-white/80">Python 3D Engine: Online</span>
            </div>
            <div class="bg-white/5 border border-white/10 p-3 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[10px] uppercase tracking-editorial text-gilt">Supabase Keep-Alive</span>
                    <span id="keepalive-dot" class="w-2 h-2 rounded-full bg-emerald-400"></span>
                </div>
                <p id="keepalive-status-text" class="text-[10px] text-white/60">Checking Supabase heartbeat...</p>
                <button type="button" onclick="pingSupabaseKeepalive()" class="w-full py-1.5 border border-gilt/40 text-gilt hover:bg-gilt hover:text-obsidian text-[10px] uppercase tracking-editorial transition-colors">
                    Ping Supabase Now
                </button>
            </div>
            <p>Vercel Hybrid Architecture</p>
            <p class="text-[10px] text-white/30">&copy; 2026 GILLD Maroquinerie</p>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Top Bar -->
        <header class="h-16 border-b border-white/10 px-4 lg:px-8 flex items-center justify-between bg-noir/50">
            <div class="flex items-center space-x-3 sm:space-x-4 min-w-0">
                <button type="button" onclick="toggleAdminSidebar()" aria-label="Open Sidebar" class="lg:hidden p-2 -ml-1 text-alabaster hover:text-gilt focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" d="M3 7h18M3 12h18M3 17h18"/></svg>
                </button>
                <span class="hidden sm:inline text-xs uppercase tracking-editorial text-white/50">Atelier Administration</span>
                <span class="hidden sm:inline text-white/20">/</span>
                <span class="text-[11px] sm:text-xs uppercase tracking-editorial text-gilt font-medium truncate">@yield('page_title', 'Dashboard')</span>
            </div>
            <div class="flex items-center space-x-3 sm:space-x-5 shrink-0">
                <div id="gilld-admin-auth-badge" class="hidden sm:flex items-center"></div>
                <a href="/admin/create" class="px-3 sm:px-4 py-1.5 bg-gilt text-obsidian text-[10px] sm:text-xs uppercase tracking-editorial font-semibold hover:bg-gilt-hover transition-colors whitespace-nowrap">
                    + Add <span class="hidden sm:inline">New </span>Piece
                </a>
            </div>
        </header>

        <main class="p-4 sm:p-8">
            @yield('content')
        </main>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const overlay = document.getElementById('admin-sidebar-overlay');
            if (!sidebar || !overlay) return;
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
    </script>
</body>
</html>
