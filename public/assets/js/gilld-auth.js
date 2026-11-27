/**
 * GILLD Atelier — Supabase Authentication Client & Editorial Access Modal
 * Syncs client/admin sessions against /api/auth/* (Supabase GoTrue).
 */

window.GilldAuth = (function() {
    const STORAGE_KEY = 'gilld_auth_session';
    let modalEl = null;
    let currentTab = 'login';

    function getSession() {
        try {
            const raw = localStorage.getItem(STORAGE_KEY);
            return raw ? JSON.parse(raw) : null;
        } catch (e) {
            return null;
        }
    }

    function setSession(session) {
        if (session) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(session));
        } else {
            localStorage.removeItem(STORAGE_KEY);
        }
        renderAuthSlot();
        renderAdminBadge();
    }

    function getUser() {
        const s = getSession();
        return s && s.user ? s.user : null;
    }

    function getAccessToken() {
        const s = getSession();
        return s && s.access_token ? s.access_token : null;
    }

    function notify(opts) {
        if (window.GilldNotify) {
            window.GilldNotify.toast(opts);
        }
    }

    function ensureModal() {
        if (modalEl && document.body.contains(modalEl)) return modalEl;

        modalEl = document.createElement('div');
        modalEl.id = 'gilld-auth-modal';
        modalEl.className = 'fixed inset-0 z-[9990] hidden items-center justify-center p-5';
        modalEl.style.background = 'rgba(14, 13, 12, 0.72)';
        modalEl.style.backdropFilter = 'blur(10px)';

        modalEl.innerHTML = `
            <div class="bg-[#FAF8F5] text-[#0E0D0C] border border-[#2A2724]/20 w-full max-w-md shadow-2xl overflow-hidden">
                <div class="bg-[#0E0D0C] text-[#FAF8F5] px-7 py-6 flex justify-between items-center border-b border-white/10">
                    <div>
                        <span class="text-[10px] uppercase tracking-[0.28em] text-[#C5A880] block">Maison GILLD</span>
                        <h3 class="font-serif text-2xl uppercase tracking-wide mt-0.5">Atelier Access</h3>
                    </div>
                    <button type="button" onclick="window.GilldAuth.closeModal()" class="text-white/60 hover:text-white text-2xl leading-none">&times;</button>
                </div>

                <div class="p-7 space-y-5">
                    <div class="grid grid-cols-2 border border-[#2A2724]/15 text-[11px] uppercase tracking-[0.18em]">
                        <button type="button" id="gilld-tab-login" onclick="window.GilldAuth.switchTab('login')" class="py-2.5 bg-[#0E0D0C] text-[#FAF8F5] font-semibold transition-colors">Sign In</button>
                        <button type="button" id="gilld-tab-signup" onclick="window.GilldAuth.switchTab('signup')" class="py-2.5 bg-transparent text-[#2A2724] hover:text-[#0E0D0C] transition-colors">Create Account</button>
                    </div>

                    <form id="gilld-auth-form" class="space-y-4">
                        <div id="gilld-auth-name-wrap" class="hidden">
                            <label class="block text-[10px] uppercase tracking-[0.2em] text-[#2A2724]/70 mb-1.5">Full Name</label>
                            <input type="text" id="gilld-auth-name" placeholder="Elena Vance" class="w-full px-3.5 py-2.5 border border-[#2A2724]/20 bg-white text-sm focus:border-[#0E0D0C] focus:outline-none" />
                        </div>

                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.2em] text-[#2A2724]/70 mb-1.5">Email Address</label>
                            <input type="email" id="gilld-auth-email" required placeholder="client@maison-gilld.com" class="w-full px-3.5 py-2.5 border border-[#2A2724]/20 bg-white text-sm focus:border-[#0E0D0C] focus:outline-none" />
                        </div>

                        <div>
                            <label class="block text-[10px] uppercase tracking-[0.2em] text-[#2A2724]/70 mb-1.5">Password</label>
                            <input type="password" id="gilld-auth-password" required minlength="6" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-[#2A2724]/20 bg-white text-sm focus:border-[#0E0D0C] focus:outline-none" />
                        </div>

                        <button type="submit" id="gilld-auth-submit" class="w-full py-3.5 bg-[#0E0D0C] text-[#FAF8F5] uppercase tracking-[0.2em] text-xs font-semibold hover:bg-[#C5A880] hover:text-[#0E0D0C] transition-colors">
                            Enter Atelier
                        </button>
                    </form>

                    <p class="text-[11px] text-[#2A2724]/60 text-center font-light">
                        Secured via Supabase Authentication. Your profile syncs across checkout & consignments.
                    </p>
                </div>
            </div>
        `;

        document.body.appendChild(modalEl);

        modalEl.addEventListener('click', (e) => {
            if (e.target === modalEl) closeModal();
        });

        modalEl.querySelector('#gilld-auth-form').addEventListener('submit', handleSubmit);
        return modalEl;
    }

    function switchTab(tab) {
        currentTab = tab === 'signup' ? 'signup' : 'login';
        const loginTab = document.getElementById('gilld-tab-login');
        const signupTab = document.getElementById('gilld-tab-signup');
        const nameWrap = document.getElementById('gilld-auth-name-wrap');
        const submitBtn = document.getElementById('gilld-auth-submit');

        if (currentTab === 'signup') {
            signupTab.className = 'py-2.5 bg-[#0E0D0C] text-[#FAF8F5] font-semibold transition-colors';
            loginTab.className = 'py-2.5 bg-transparent text-[#2A2724] hover:text-[#0E0D0C] transition-colors';
            nameWrap.classList.remove('hidden');
            submitBtn.innerText = 'Create Atelier Profile';
        } else {
            loginTab.className = 'py-2.5 bg-[#0E0D0C] text-[#FAF8F5] font-semibold transition-colors';
            signupTab.className = 'py-2.5 bg-transparent text-[#2A2724] hover:text-[#0E0D0C] transition-colors';
            nameWrap.classList.add('hidden');
            submitBtn.innerText = 'Enter Atelier';
        }
    }

    function openModal(tab = 'login') {
        const m = ensureModal();
        switchTab(tab);
        m.classList.remove('hidden');
        m.classList.add('flex');
    }

    function closeModal() {
        if (!modalEl) return;
        modalEl.classList.add('hidden');
        modalEl.classList.remove('flex');
    }

    async function handleSubmit(e) {
        e.preventDefault();
        const email = document.getElementById('gilld-auth-email').value.trim();
        const password = document.getElementById('gilld-auth-password').value;
        const fullName = document.getElementById('gilld-auth-name').value.trim();
        const btn = document.getElementById('gilld-auth-submit');
        const prevText = btn.innerText;
        btn.disabled = true;
        btn.innerText = 'Authenticating...';

        try {
            const endpoint = currentTab === 'signup' ? '/api/auth/signup' : '/api/auth/login';
            const body = currentTab === 'signup' ? { email, password, full_name: fullName } : { email, password };
            const res = await fetch(endpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(body)
            });
            const data = await res.json();

            if (!res.ok) {
                notify({
                    title: 'Authentication Notice',
                    message: data.detail || 'Unable to verify credentials.',
                    type: 'error'
                });
                return;
            }

            if (data.requires_confirmation) {
                closeModal();
                notify({
                    title: 'Verification Dispatched',
                    message: `Please confirm ${email} via your inbox, then sign in.`,
                    type: 'info',
                    duration: 5500
                });
                return;
            }

            setSession({
                access_token: data.access_token,
                refresh_token: data.refresh_token,
                user: data.user
            });
            closeModal();

            const display = (data.user && data.user.user_metadata && data.user.user_metadata.full_name) || email;
            notify({
                title: currentTab === 'signup' ? 'Welcome to GILLD' : 'Signed In',
                message: `Authenticated as ${display}.`,
                type: 'success'
            });

            if (typeof window.onGilldAuthChange === 'function') {
                window.onGilldAuthChange(data.user);
            }
        } catch (err) {
            notify({
                title: 'Connection Error',
                message: 'Could not reach Supabase authentication service.',
                type: 'error'
            });
        } finally {
            btn.disabled = false;
            btn.innerText = prevText;
        }
    }

    async function logout() {
        const token = getAccessToken();
        try {
            if (token) {
                await fetch('/api/auth/logout', {
                    method: 'POST',
                    headers: { 'Authorization': 'Bearer ' + token }
                });
            }
        } catch (e) {}
        setSession(null);
        notify({
            title: 'Session Closed',
            message: 'You have signed out of GILLD Atelier.',
            type: 'info'
        });
        if (typeof window.onGilldAuthChange === 'function') {
            window.onGilldAuthChange(null);
        }
    }

    function renderAuthSlot() {
        const slot = document.getElementById('gilld-auth-slot');
        if (!slot) return;
        const user = getUser();
        if (user) {
            const label = (user.user_metadata && user.user_metadata.full_name) || (user.email || 'Member').split('@')[0];
            slot.innerHTML = `
                <div class="flex items-center space-x-3">
                    <span class="hidden sm:inline-block text-[10px] uppercase tracking-[0.18em] text-[#C5A880] font-semibold">${label}</span>
                    <button type="button" onclick="window.GilldAuth.logout()" class="px-2.5 py-1 border border-stone/20 text-[10px] uppercase tracking-[0.18em] hover:border-[#0E0D0C] transition-colors">
                        Sign Out
                    </button>
                </div>
            `;
        } else {
            slot.innerHTML = `
                <button type="button" onclick="window.GilldAuth.openModal('login')" class="px-3 py-1.5 border border-stone/20 text-[11px] uppercase tracking-[0.18em] hover:border-[#C5A880] hover:text-[#C5A880] transition-colors">
                    Sign In
                </button>
            `;
        }
    }

    function renderAdminBadge() {
        const el = document.getElementById('gilld-admin-auth-badge');
        if (!el) return;
        const user = getUser();
        if (user) {
            el.innerHTML = `
                <span class="text-[10px] uppercase tracking-[0.18em] text-[#C5A880]">${user.email}</span>
                <button type="button" onclick="window.GilldAuth.logout()" class="ml-3 text-[10px] uppercase tracking-[0.18em] text-white/60 hover:text-white underline">Sign Out</button>
            `;
        } else {
            el.innerHTML = `
                <button type="button" onclick="window.GilldAuth.openModal('login')" class="px-3 py-1 border border-white/20 text-[10px] uppercase tracking-[0.18em] text-white/80 hover:border-[#C5A880] hover:text-[#C5A880] transition-colors">
                    Curator Sign In
                </button>
            `;
        }
    }

    async function verifySession() {
        const token = getAccessToken();
        if (!token) return null;
        try {
            const res = await fetch('/api/auth/me', {
                headers: { 'Authorization': 'Bearer ' + token }
            });
            if (!res.ok) {
                setSession(null);
                return null;
            }
            const data = await res.json();
            if (data && data.user) {
                const s = getSession() || {};
                s.user = data.user;
                setSession(s);
                return data.user;
            }
        } catch (e) {}
        return getUser();
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderAuthSlot();
        renderAdminBadge();
        verifySession();
    });

    return {
        openModal,
        closeModal,
        switchTab,
        logout,
        getUser,
        getSession,
        getAccessToken,
        renderAuthSlot,
        renderAdminBadge
    };
})();
