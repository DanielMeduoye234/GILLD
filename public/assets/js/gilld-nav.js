/**
 * GILLD Atelier — Editorial Mobile Navigation Drawer & Bag Counter Sync
 * Self-injects the full-height Obsidian Noir mobile drawer and animated hamburger CSS.
 */

window.GilldNav = (function() {
    let injected = false;
    let isOpen = false;
    let backdropEl = null;
    let drawerEl = null;

    function injectStyles() {
        if (document.getElementById('gilld-nav-styles')) return;
        const css = `
            .gilld-burger {
                width: 40px;
                height: 40px;
                display: inline-flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 6px;
                background: transparent;
                border: none;
                cursor: pointer;
                padding: 0;
            }
            .gilld-burger-bar {
                display: block;
                width: 22px;
                height: 1.5px;
                background: #0E0D0C;
                transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease, background-color 0.2s ease;
                transform-origin: center;
            }
            .gilld-burger--light .gilld-burger-bar {
                background: #FAF8F5;
            }
            .gilld-burger.is-open .gilld-burger-bar:first-child {
                transform: translateY(3.75px) rotate(45deg);
            }
            .gilld-burger.is-open .gilld-burger-bar:last-child {
                transform: translateY(-3.75px) rotate(-45deg);
            }
            #gilld-mobile-backdrop {
                position: fixed;
                inset: 0;
                z-index: 9980;
                background: rgba(14, 13, 12, 0.65);
                backdrop-filter: blur(8px);
                -webkit-backdrop-filter: blur(8px);
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.3s ease;
            }
            #gilld-mobile-backdrop.is-open {
                opacity: 1;
                pointer-events: auto;
            }
            #gilld-mobile-drawer {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 84vw;
                max-width: 320px;
                z-index: 9985;
                background: #0E0D0C;
                color: #FAF8F5;
                border-right: 1px solid rgba(197, 168, 128, 0.22);
                transform: translateX(-100%);
                transition: transform 0.34s cubic-bezier(0.22, 1, 0.36, 1);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                overflow-y: auto;
            }
            #gilld-mobile-drawer.is-open {
                transform: translateX(0);
            }
        `;
        const style = document.createElement('style');
        style.id = 'gilld-nav-styles';
        style.textContent = css;
        document.head.appendChild(style);
    }

    function ensureDrawer() {
        injectStyles();
        if (injected && document.body.contains(drawerEl)) return;
        injected = true;

        backdropEl = document.createElement('div');
        backdropEl.id = 'gilld-mobile-backdrop';
        backdropEl.addEventListener('click', close);

        drawerEl = document.createElement('aside');
        drawerEl.id = 'gilld-mobile-drawer';
        drawerEl.setAttribute('aria-label', 'Mobile Navigation');

        const path = window.location.pathname || '/';
        const links = [
            { href: '/', label: '3D Flow Home', active: path === '/' },
            { href: '/catalog', label: 'Curation Archive', active: path.startsWith('/catalog') },
            { href: '/sell', label: 'Consign & Sell', active: path.startsWith('/sell') },
            { href: '/checkout', label: 'Client Checkout', active: path.startsWith('/checkout') },
            { href: '/#craft-manifesto', label: 'Craftsmanship', active: false }
        ];

        const navHtml = links.map(item => `
            <a href="${item.href}" onclick="window.GilldNav.close()" class="block py-3 border-b border-white/10 font-serif text-2xl tracking-wide transition-colors ${item.active ? 'text-[#C5A880]' : 'text-[#FAF8F5] hover:text-[#C5A880]'}">
                ${item.label}
            </a>
        `).join('');

        drawerEl.innerHTML = `
            <div class="p-6 space-y-6">
                <div class="flex items-center justify-between pb-5 border-b border-white/10">
                    <div>
                        <span class="font-serif text-2xl tracking-[0.28em] uppercase text-[#FAF8F5] block">GILLD</span>
                        <span class="text-[8px] uppercase tracking-[0.32em] text-[#C5A880] block mt-0.5">Maison de Maroquinerie</span>
                    </div>
                    <button type="button" onclick="window.GilldNav.close()" aria-label="Close Menu" class="w-9 h-9 flex items-center justify-center text-white/70 hover:text-white text-2xl leading-none">&times;</button>
                </div>

                <nav class="space-y-1">
                    ${navHtml}
                </nav>

                <div id="gilld-mobile-auth-box" class="bg-white/5 border border-white/10 p-4 space-y-3"></div>

                <div class="pt-1">
                    <a href="/admin" onclick="window.GilldNav.close()" class="inline-flex items-center space-x-2 text-[10px] uppercase tracking-[0.22em] text-white/60 hover:text-[#C5A880] transition-colors">
                        <span>Atelier Admin (/admin)</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>

            <div class="p-6 border-t border-white/10 text-[10px] uppercase tracking-[0.22em] text-white/40 space-y-1">
                <p class="text-[#C5A880]">Florence · Paris · New York</p>
                <p>&copy; 2026 GILLD Atelier</p>
            </div>
        `;

        document.body.appendChild(backdropEl);
        document.body.appendChild(drawerEl);
        renderAuthState();
    }

    function renderAuthState() {
        const box = document.getElementById('gilld-mobile-auth-box');
        if (!box) return;
        const user = window.GilldAuth && typeof window.GilldAuth.getUser === 'function'
            ? window.GilldAuth.getUser()
            : null;

        if (user) {
            const name = (user.user_metadata && user.user_metadata.full_name) || user.email || 'Member';
            box.innerHTML = `
                <div class="space-y-2">
                    <span class="text-[9px] uppercase tracking-[0.22em] text-[#C5A880] block">Authenticated Client</span>
                    <p class="text-xs text-[#FAF8F5] font-medium truncate">${name}</p>
                    <p class="text-[11px] text-white/55 truncate">${user.email || ''}</p>
                    <button type="button" onclick="window.GilldNav.close(); window.GilldAuth.logout();" class="w-full mt-2 py-2 border border-white/20 text-[10px] uppercase tracking-[0.2em] text-white/80 hover:border-[#C5A880] hover:text-[#C5A880] transition-colors">
                        Sign Out
                    </button>
                </div>
            `;
        } else {
            box.innerHTML = `
                <div class="space-y-2.5">
                    <span class="text-[9px] uppercase tracking-[0.22em] text-[#C5A880] block">Client Profile</span>
                    <p class="text-[11px] text-white/65 font-light">Sign in to sync your acquisitions and consignments.</p>
                    <button type="button" onclick="window.GilldNav.close(); if (window.GilldAuth) window.GilldAuth.openModal('login');" class="w-full py-2.5 bg-[#C5A880] text-[#0E0D0C] text-[10px] uppercase tracking-[0.2em] font-semibold hover:bg-[#D9BC94] transition-colors">
                        Sign In / Register
                    </button>
                </div>
            `;
        }
    }

    function syncBurgerButtons() {
        document.querySelectorAll('[data-gilld-burger]').forEach(btn => {
            if (isOpen) btn.classList.add('is-open');
            else btn.classList.remove('is-open');
            btn.setAttribute('aria-expanded', String(isOpen));
        });
    }

    function open() {
        ensureDrawer();
        renderAuthState();
        isOpen = true;
        backdropEl.classList.add('is-open');
        drawerEl.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        syncBurgerButtons();
    }

    function close() {
        if (!drawerEl) return;
        isOpen = false;
        backdropEl.classList.remove('is-open');
        drawerEl.classList.remove('is-open');
        document.body.style.overflow = '';
        syncBurgerButtons();
    }

    function toggle() {
        if (isOpen) close();
        else open();
    }

    function updateBagCounters() {
        let count = 0;
        try {
            const cart = JSON.parse(localStorage.getItem('gilld_cart') || '[]');
            count = cart.reduce((sum, item) => sum + Number(item.quantity || 1), 0);
        } catch (e) {}
        const counter = document.getElementById('cart-counter');
        if (counter) counter.innerText = String(count);
        document.querySelectorAll('.gilld-bag-count').forEach(el => {
            el.innerText = String(count);
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && isOpen) close();
    });

    document.addEventListener('DOMContentLoaded', () => {
        injectStyles();
        updateBagCounters();
        if (window.GilldAuth && typeof window.GilldAuth.renderAuthSlot === 'function') {
            const origRender = window.GilldAuth.renderAuthSlot;
            window.GilldAuth.renderAuthSlot = function() {
                origRender();
                renderAuthState();
            };
        }
    });

    window.addEventListener('storage', (e) => {
        if (e.key === 'gilld_cart') updateBagCounters();
        if (e.key === 'gilld_auth_session') renderAuthState();
    });

    return { open, close, toggle, updateBagCounters, renderAuthState };
})();
