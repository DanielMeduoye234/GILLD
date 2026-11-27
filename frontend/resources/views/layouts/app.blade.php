<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GILLD — Maison de Maroquinerie et Sculptures Portables')</title>
    
    <!-- Editorial Typography: Italiana & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Italiana&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Prata&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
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
                        linen: '#F3F0EA',
                        gilt: '#C5A880',
                        'gilt-hover': '#D9BC94',
                        brass: '#D4AF37',
                        palladium: '#DFE3E6',
                        oxblood: '#4D1C22'
                    },
                    fontFamily: {
                        serif: ['Italiana', 'Prata', 'serif'],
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
    <!-- GILLD 3D Core Scripts -->
    <script src="/assets/js/three-bag-generator.js"></script>
    <script src="/assets/js/three-flow.js"></script>
    <script src="/assets/js/three-viewer.js"></script>
    <script src="/assets/js/image-to-3d.js"></script>
    <script src="/assets/js/gilld-notify.js"></script>
    <script src="/assets/js/gilld-auth.js"></script>
    <script src="/assets/js/gilld-nav.js"></script>

    <style>
        ::selection {
            background-color: #C5A880;
            color: #0E0D0C;
        }
        .grain-overlay {
            background-image: radial-gradient(rgba(20, 20, 20, 0.04) 1px, transparent 0);
            background-size: 24px 24px;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #0E0D0C;
        }
        ::-webkit-scrollbar-thumb {
            background: #2A2724;
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #C5A880;
        }
    </style>
</head>
<body class="bg-alabaster text-obsidian font-sans antialiased selection:bg-gilt selection:text-obsidian flex flex-col min-h-screen grain-overlay">

    <!-- Top Atelier Announcement Bar -->
    <div class="bg-obsidian text-alabaster text-[9px] sm:text-[11px] tracking-editorial py-2 px-4 sm:px-6 flex justify-center md:justify-between items-center border-b border-white/5 uppercase text-center">
        <span class="text-white/65 truncate">Florentine Hand-Stitched Leatherwork · Worldwide Insured Courier</span>
        <div class="hidden md:flex items-center space-x-6 text-white/70">
            <a href="/sell" class="hover:text-gilt transition-colors">Consign a Bag</a>
            <span class="text-white/20">|</span>
            <a href="/admin" class="hover:text-gilt transition-colors">Atelier Access (/admin)</a>
        </div>
    </div>

    <!-- Editorial Navigation Bar -->
    <header class="sticky top-0 z-40 bg-alabaster/90 backdrop-blur-md border-b border-stone/10 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 md:h-20 grid grid-cols-3 md:flex items-center justify-between">
            
            <!-- Mobile Hamburger + Left Links -->
            <div class="flex items-center">
                <button type="button" data-gilld-burger onclick="window.GilldNav.toggle()" aria-label="Open Navigation" aria-expanded="false" class="gilld-burger md:hidden -ml-2">
                    <span class="gilld-burger-bar"></span>
                    <span class="gilld-burger-bar"></span>
                </button>
                <nav class="hidden md:flex items-center space-x-8 text-[12px] uppercase tracking-editorial font-medium">
                    <a href="/catalog" class="hover:text-gilt transition-colors">Curation</a>
                    <a href="/#flow-section" class="hover:text-gilt transition-colors">3D Flow</a>
                    <a href="/sell" class="hover:text-gilt transition-colors">Consign & Sell</a>
                    <a href="/#craft-manifesto" class="hover:text-gilt transition-colors">Craftsmanship</a>
                </nav>
            </div>

            <!-- Brand Logo: GILLD -->
            <a href="/" class="flex flex-col items-center justify-self-center group text-center">
                <div class="flex items-center space-x-1.5 sm:space-x-2">
                    <svg class="w-4 h-4 sm:w-6 sm:h-6 text-gilt transform group-hover:rotate-45 transition-transform duration-500" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width="4.5">
                        <circle cx="50" cy="50" r="42" stroke="#C5A880" stroke-width="3" stroke-dasharray="2 3"/>
                        <rect x="28" y="28" width="44" height="44" rx="6" stroke="#0E0D0C" stroke-width="4.5"/>
                        <path d="M42 50H58M50 42V58" stroke="#C5A880" stroke-width="4" stroke-linecap="round"/>
                    </svg>
                    <span class="font-serif text-2xl sm:text-3xl md:text-4xl tracking-ultra font-normal text-obsidian uppercase">GILLD</span>
                </div>
                <span class="text-[7px] sm:text-[9px] uppercase tracking-[0.28em] sm:tracking-[0.35em] text-stone/70 -mt-0.5 sm:-mt-1 font-sans">Maison de Maroquinerie</span>
            </a>

            <!-- Right Controls: Auth + Admin + Bag -->
            <div class="flex items-center justify-end space-x-3 sm:space-x-5 text-[12px] uppercase tracking-editorial">
                <div id="gilld-auth-slot" class="hidden md:flex items-center"></div>
                <a href="/admin" class="hidden lg:inline-block px-3 py-1.5 border border-stone/20 text-[11px] hover:border-gilt hover:text-gilt transition-colors">
                    Admin Portal
                </a>
                <a href="/checkout" class="flex items-center space-x-1.5 sm:space-x-2 hover:text-gilt transition-colors focus:outline-none">
                    <svg class="w-4 h-4 md:hidden text-obsidian" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    <span class="hidden md:inline font-serif text-sm">Bag</span>
                    <span id="cart-counter" class="w-5 h-5 rounded-full bg-obsidian text-alabaster text-[10px] flex items-center justify-center font-sans">0</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Slot -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Slide-over Cart / Acquisition Drawer -->
    <div id="cart-drawer-overlay" class="fixed inset-0 bg-obsidian/60 backdrop-blur-sm z-50 opacity-0 pointer-events-none transition-opacity duration-300" onclick="toggleCartDrawer()"></div>
    <div id="cart-drawer" class="fixed top-0 right-0 h-full w-full max-w-md bg-alabaster shadow-2xl z-50 transform translate-x-full transition-transform duration-300 ease-out border-l border-stone/10 flex flex-col">
        <div class="p-6 border-b border-stone/10 flex justify-between items-center bg-white/40">
            <div>
                <h3 class="font-serif text-2xl">Your Acquisition Bag</h3>
                <p class="text-[11px] tracking-editorial uppercase text-stone/70">Atelier Private Allocation</p>
            </div>
            <button onclick="toggleCartDrawer()" class="text-stone hover:text-obsidian p-2 text-xl">&times;</button>
        </div>

        <div id="cart-items" class="flex-1 overflow-y-auto p-6 space-y-6">
            <div id="cart-empty-state" class="py-16 text-center text-stone/60">
                <svg class="w-12 h-12 mx-auto mb-4 text-stone/40 stroke-1" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <p class="font-serif text-lg text-stone/80">Your bag is currently empty.</p>
                <p class="text-xs text-stone/60 mt-1">Explore our sculptural 3D collections.</p>
                <a href="/catalog" onclick="toggleCartDrawer()" class="mt-6 inline-block px-6 py-2.5 bg-obsidian text-alabaster text-xs tracking-editorial uppercase hover:bg-gilt hover:text-obsidian transition-colors">
                    View Catalog
                </a>
            </div>
        </div>

        <div class="p-6 border-t border-stone/10 bg-white/50 space-y-4">
            <div class="flex justify-between text-sm">
                <span class="tracking-editorial uppercase text-stone/70">Subtotal</span>
                <span id="cart-subtotal" class="font-serif font-medium text-lg">$0.00</span>
            </div>
            <p class="text-[11px] text-stone/60">Complimentary global armored courier & authentication dossier included with every piece.</p>
            <button onclick="proceedToCheckout()" class="w-full py-4 bg-obsidian text-alabaster uppercase tracking-editorial text-xs font-semibold hover:bg-gilt hover:text-obsidian transition-colors">
                Proceed to Checkout
            </button>
        </div>
    </div>

    <!-- Editorial Footer -->
    <footer class="bg-obsidian text-alabaster border-t border-white/10 mt-24">
        <div class="max-w-7xl mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 border-b border-white/10 pb-16">
                <!-- Brand Manifesto -->
                <div class="space-y-4 md:col-span-1">
                    <div class="flex items-center space-x-2">
                        <span class="font-serif text-2xl tracking-ultra uppercase text-alabaster">GILLD</span>
                    </div>
                    <p class="text-xs text-white/60 leading-relaxed font-light">
                        Maison de Maroquinerie et Sculptures Portables. Handcrafting sculptural leather goods between Florence, Paris, and New York. Featuring real-time WebGL 3D architectural flows and collector consignments.
                    </p>
                </div>

                <!-- Curation Links -->
                <div>
                    <h4 class="text-xs uppercase tracking-editorial text-gilt mb-4 font-semibold">Collections</h4>
                    <ul class="space-y-2.5 text-xs text-white/70">
                        <li><a href="/catalog?category=Shoulder" class="hover:text-alabaster transition-colors">Shoulder Silhouettes</a></li>
                        <li><a href="/catalog?category=Tote" class="hover:text-alabaster transition-colors">Architectural Totes</a></li>
                        <li><a href="/catalog?category=Crossbody" class="hover:text-alabaster transition-colors">Monolith Crossbody</a></li>
                        <li><a href="/catalog?category=Clutch" class="hover:text-alabaster transition-colors">Origami Envelopes</a></li>
                    </ul>
                </div>

                <!-- Selling & Admin -->
                <div>
                    <h4 class="text-xs uppercase tracking-editorial text-gilt mb-4 font-semibold">Consignment & Atelier</h4>
                    <ul class="space-y-2.5 text-xs text-white/70">
                        <li><a href="/sell" class="hover:text-alabaster transition-colors">Consign With 3D Preview</a></li>
                        <li><a href="/admin" class="hover:text-alabaster transition-colors">Admin Dashboard (/admin)</a></li>
                        <li><a href="/admin/create" class="hover:text-alabaster transition-colors">Add Product / 2D-to-3D</a></li>
                        <li><span class="text-white/40">Authentication Standards</span></li>
                    </ul>
                </div>

                <!-- Atelier Locations -->
                <div>
                    <h4 class="text-xs uppercase tracking-editorial text-gilt mb-4 font-semibold">Atelier Locations</h4>
                    <div class="space-y-3 text-xs text-white/70 font-light">
                        <p><strong class="font-normal text-white">Florence</strong> — Via de' Tornabuoni, 14</p>
                        <p><strong class="font-normal text-white">Paris</strong> — Rue Saint-Honoré, 228</p>
                        <p><strong class="font-normal text-white">New York</strong> — Mercer Street, SoHo</p>
                    </div>
                </div>
            </div>

            <div class="pt-8 flex flex-col md:flex-row justify-between items-center text-[11px] text-white/40 uppercase tracking-editorial space-y-4 md:space-y-0">
                <p>&copy; 2026 GILLD Atelier. All rights reserved.</p>
                <div class="flex space-x-6">
                    <span>Privacy Policy</span>
                    <span>Terms of Consignment</span>
                    <span>Craftsmanship Guarantee</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Cart Drawer Scripts -->
    <script>
        let cart = JSON.parse(localStorage.getItem('gilld_cart') || '[]');

        function updateCartUI() {
            const counter = document.getElementById('cart-counter');
            if (counter) counter.innerText = cart.length;

            const cartContainer = document.getElementById('cart-items');
            const subtotalEl = document.getElementById('cart-subtotal');
            if (!cartContainer) return;

            if (cart.length === 0) {
                cartContainer.innerHTML = `
                    <div class="py-16 text-center text-stone/60">
                        <p class="font-serif text-lg text-stone/80">Your bag is currently empty.</p>
                        <p class="text-xs text-stone/60 mt-1">Explore our sculptural 3D collections.</p>
                        <a href="/catalog" onclick="toggleCartDrawer()" class="mt-6 inline-block px-6 py-2.5 bg-obsidian text-alabaster text-xs tracking-editorial uppercase hover:bg-gilt hover:text-obsidian transition-colors">
                            View Catalog
                        </a>
                    </div>
                `;
                if (subtotalEl) subtotalEl.innerText = '$0.00';
                return;
            }

            let subtotal = 0;
            let html = '';
            cart.forEach((item, index) => {
                subtotal += parseFloat(item.price || 0);
                html += `
                    <div class="flex space-x-4 border-b border-stone/10 pb-4">
                        <img src="${item.image_url}" alt="${item.title}" class="w-16 h-20 object-cover bg-linen" />
                        <div class="flex-1">
                            <h4 class="font-serif text-base">${item.title}</h4>
                            <p class="text-[11px] text-stone/70 uppercase tracking-editorial">${item.material || 'Box Calfskin'} · ${item.hardware || 'Gold'}</p>
                            <p class="font-serif text-sm mt-1">$${item.price.toLocaleString()}</p>
                        </div>
                        <button onclick="removeFromCart(${index})" class="text-stone/50 hover:text-oxblood text-xs">&times;</button>
                    </div>
                `;
            });

            cartContainer.innerHTML = html;
            if (subtotalEl) subtotalEl.innerText = '$' + subtotal.toLocaleString('en-US', { minimumFractionDigits: 2 });
        }

        function addToCart(product) {
            const idx = cart.findIndex(c => c.id === product.id);
            if (idx >= 0) {
                cart[idx].quantity = (cart[idx].quantity || 1) + 1;
            } else {
                cart.push(Object.assign({ quantity: 1 }, product));
            }
            localStorage.setItem('gilld_cart', JSON.stringify(cart));
            updateCartUI();
            if (window.GilldNotify) {
                window.GilldNotify.toast({
                    title: 'Added to Your Bag',
                    message: `${product.title} reserved. Proceeding to Flutterwave checkout...`,
                    type: 'success',
                    duration: 1800
                });
            }
            setTimeout(() => { window.location.href = '/checkout'; }, 650);
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            localStorage.setItem('gilld_cart', JSON.stringify(cart));
            updateCartUI();
        }

        function toggleCartDrawer(forceOpen = null) {
            const overlay = document.getElementById('cart-drawer-overlay');
            const drawer = document.getElementById('cart-drawer');
            if (!overlay || !drawer) return;

            const isOpen = !drawer.classList.contains('translate-x-full');
            const shouldOpen = forceOpen !== null ? forceOpen : !isOpen;

            if (shouldOpen) {
                overlay.classList.remove('opacity-0', 'pointer-events-none');
                drawer.classList.remove('translate-x-full');
            } else {
                overlay.classList.add('opacity-0', 'pointer-events-none');
                drawer.classList.add('translate-x-full');
            }
        }

        function proceedToCheckout() {
            if (cart.length === 0) {
                if (window.GilldNotify) {
                    window.GilldNotify.toast({
                        title: 'Acquisition Bag Empty',
                        message: 'Please select a piece to acquire.',
                        type: 'info'
                    });
                }
                return;
            }
            window.location.href = '/checkout';
        }

        // Initialize cart on page load
        document.addEventListener('DOMContentLoaded', updateCartUI);
    </script>
</body>
</html>
