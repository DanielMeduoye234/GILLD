@extends('layouts.app')

@section('title', 'Private Client Checkout — GILLD Atelier')

@section('content')
<script src="https://checkout.flutterwave.com/v3.js"></script>

<div class="max-w-7xl mx-auto px-6 py-12 w-full">

    <div id="order-confirmed-panel" class="hidden max-w-3xl mx-auto bg-white border-2 border-gilt p-10 shadow-sm space-y-6">
        <div class="flex items-center justify-between border-b border-stone/10 pb-6">
            <div>
                <span class="text-[11px] uppercase tracking-editorial text-gilt font-semibold">Acquisition Confirmed</span>
                <h1 class="font-serif text-4xl text-obsidian uppercase mt-1">Thank You</h1>
            </div>
            <div class="w-12 h-12 rounded-full bg-obsidian text-gilt flex items-center justify-center font-serif text-xl">✓</div>
        </div>
        <p class="text-sm text-stone/80 font-light leading-relaxed">
            Your piece has been reserved in the GILLD Florentine Archive and your order dossier has been recorded in Supabase.
        </p>
        <div class="bg-linen/60 border border-stone/10 p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <span class="text-stone/50 uppercase tracking-editorial block text-[10px]">Order Reference</span>
                <span id="conf-order-id" class="font-mono text-sm font-semibold text-obsidian mt-1 block">GILLD-ORD</span>
            </div>
            <div>
                <span class="text-stone/50 uppercase tracking-editorial block text-[10px]">Flutterwave Transaction Ref</span>
                <span id="conf-tx-ref" class="font-mono text-sm font-semibold text-obsidian mt-1 block">FLW-TX</span>
            </div>
            <div>
                <span class="text-stone/50 uppercase tracking-editorial block text-[10px]">Client & Destination</span>
                <span id="conf-destination" class="text-obsidian mt-1 block">—</span>
            </div>
            <div>
                <span class="text-stone/50 uppercase tracking-editorial block text-[10px]">Settled Total</span>
                <span id="conf-total" class="font-serif text-lg text-obsidian mt-1 block">$0.00</span>
            </div>
        </div>
        <div class="flex flex-wrap gap-4 pt-2">
            <a href="/catalog" class="px-8 py-3.5 bg-obsidian text-alabaster uppercase tracking-editorial text-xs font-semibold hover:bg-gilt hover:text-obsidian transition-colors">
                Explore More Works &rarr;
            </a>
            <a href="/" class="px-6 py-3.5 border border-stone/20 uppercase tracking-editorial text-xs hover:border-obsidian transition-colors">
                Return to 3D Flow
            </a>
        </div>
    </div>

    <div id="checkout-workspace" class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-7 space-y-8">
            <div>
                <span class="text-[11px] uppercase tracking-editorial text-gilt font-semibold">Private Settlement</span>
                <h1 class="font-serif text-4xl sm:text-5xl text-obsidian uppercase mt-1">Client Checkout</h1>
            </div>

            <div id="checkout-auth-banner" class="bg-white border border-stone/10 p-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <div>
                    <span class="text-xs font-medium text-obsidian block">Sign in for instant dossier sync</span>
                    <span class="text-[11px] text-stone/60 font-light">Link this acquisition directly to your Supabase client profile.</span>
                </div>
                <button type="button" onclick="window.GilldAuth.openModal('login')" class="px-4 py-2 border border-obsidian text-[11px] uppercase tracking-editorial hover:bg-obsidian hover:text-alabaster transition-colors">
                    Sign In / Register
                </button>
            </div>

            <form id="checkout-form" class="bg-white border border-stone/10 p-8 shadow-sm space-y-6">
                <h2 class="font-serif text-2xl text-obsidian uppercase border-b border-stone/10 pb-3">1. Delivery Dossier</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] uppercase tracking-editorial text-stone/70 mb-1.5 font-medium">Full Name *</label>
                        <input type="text" id="chk-name" required placeholder="Elena Vance" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-editorial text-stone/70 mb-1.5 font-medium">Email Address *</label>
                        <input type="email" id="chk-email" required placeholder="elena@example.com" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] uppercase tracking-editorial text-stone/70 mb-1.5 font-medium">Phone Number *</label>
                        <input type="tel" id="chk-phone" required placeholder="+1 212 555 0198" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-editorial text-stone/70 mb-1.5 font-medium">Settlement Currency</label>
                        <select id="chk-currency" onchange="renderCheckoutBag()" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white">
                            <option value="USD">USD ($) — International</option>
                            <option value="NGN">NGN (₦) — Flutterwave Local Test (1 USD = 1,600 NGN)</option>
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-[10px] uppercase tracking-editorial text-stone/70 mb-1.5 font-medium">Street Address *</label>
                    <input type="text" id="chk-address" required placeholder="42 Mercer Street, Suite 4B" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] uppercase tracking-editorial text-stone/70 mb-1.5 font-medium">City *</label>
                        <input type="text" id="chk-city" required placeholder="New York" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                    </div>
                    <div>
                        <label class="block text-[10px] uppercase tracking-editorial text-stone/70 mb-1.5 font-medium">Country *</label>
                        <input type="text" id="chk-country" required placeholder="United States" class="w-full px-4 py-3 border border-stone/20 focus:border-obsidian focus:outline-none text-sm bg-white" />
                    </div>
                </div>

                <div class="pt-4 border-t border-stone/10 space-y-4">
                    <div class="flex justify-between items-center">
                        <h2 class="font-serif text-2xl text-obsidian uppercase">2. Flutterwave Settlement</h2>
                        <span class="text-[10px] uppercase tracking-editorial px-2.5 py-1 bg-linen text-stone/80 border border-stone/15">Sandbox Test Mode</span>
                    </div>
                    <div class="bg-obsidian text-alabaster p-5 border border-gilt/30 space-y-3">
                        <div class="flex justify-between items-center text-xs">
                            <span class="uppercase tracking-editorial text-gilt">Flutterwave v3 Inline</span>
                            <span id="flw-key-label" class="font-mono text-[10px] text-white/60">FLWPUBK_TEST-SANDBOXDEMOKEY-X</span>
                        </div>
                        <details class="border-t border-white/10 pt-3">
                            <summary class="cursor-pointer text-[11px] uppercase tracking-editorial text-gilt">
                                View Official Flutterwave Test Cards (Click to Copy)
                            </summary>
                            <div class="mt-3 space-y-2.5 text-[11px] text-white/80">
                                <div class="bg-white/5 p-3 flex justify-between items-center">
                                    <div>
                                        <strong class="text-white block">Visa (3DS Auth)</strong>
                                        <span class="font-mono">4187427415564246 · Exp 09/32 · CVV 828 · OTP 12345</span>
                                    </div>
                                    <button type="button" onclick="copyTestCard('4187427415564246', 'Visa 3DS')" class="px-2.5 py-1 bg-gilt text-obsidian text-[10px] uppercase tracking-editorial font-semibold">Copy</button>
                                </div>
                                <div class="bg-white/5 p-3 flex justify-between items-center">
                                    <div>
                                        <strong class="text-white block">Mastercard (PIN Auth)</strong>
                                        <span class="font-mono">5531886652142950 · Exp 09/32 · CVV 564 · PIN 3310 · OTP 12345</span>
                                    </div>
                                    <button type="button" onclick="copyTestCard('5531886652142950', 'Mastercard PIN')" class="px-2.5 py-1 bg-gilt text-obsidian text-[10px] uppercase tracking-editorial font-semibold">Copy</button>
                                </div>
                            </div>
                        </details>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                        <button type="button" onclick="initiateFlutterwavePayment()" class="w-full py-4 bg-obsidian text-alabaster uppercase tracking-editorial text-xs font-semibold hover:bg-gilt hover:text-obsidian transition-colors shadow-lg">
                            Pay with Flutterwave &rarr;
                        </button>
                        <button type="button" onclick="completeSandboxOrder('SANDBOX-' + Date.now(), 'FLW-LOCAL-TEST')" class="w-full py-4 border border-stone/25 text-obsidian uppercase tracking-editorial text-xs font-semibold hover:border-obsidian transition-colors">
                            Instant Test Checkout
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="lg:col-span-5 bg-white border border-stone/10 p-8 shadow-sm sticky top-28 space-y-6">
            <div class="flex justify-between items-baseline border-b border-stone/10 pb-4">
                <h2 class="font-serif text-2xl text-obsidian uppercase">Acquisition Bag</h2>
                <span id="bag-count-label" class="text-xs uppercase tracking-editorial text-stone/60">0 Pieces</span>
            </div>
            <div id="checkout-bag-items" class="space-y-5 max-h-[420px] overflow-y-auto pr-1"></div>
            <div class="border-t border-stone/10 pt-5 space-y-3 text-xs">
                <div class="flex justify-between text-stone/70">
                    <span class="uppercase tracking-editorial">Armored Global Courier</span>
                    <span>Complimentary</span>
                </div>
                <div class="flex justify-between items-baseline pt-3 border-t border-stone/10">
                    <span class="uppercase tracking-editorial font-semibold text-obsidian">Total Due</span>
                    <span id="checkout-total-display" class="font-serif text-3xl text-obsidian">$0.00</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let flwPublicKey = 'FLWPUBK_TEST-SANDBOXDEMOKEY-X';
    const NGN_RATE = 1600;
    function getCart() { try { return JSON.parse(localStorage.getItem('gilld_cart') || '[]'); } catch (e) { return []; } }
    function saveCart(items) { localStorage.setItem('gilld_cart', JSON.stringify(items)); renderCheckoutBag(); }
    function updateQty(index, delta) {
        const cart = getCart();
        if (!cart[index]) return;
        const next = (cart[index].quantity || 1) + delta;
        if (next <= 0) cart.splice(index, 1);
        else cart[index].quantity = next;
        saveCart(cart);
    }
    function removeBagItem(index) {
        const cart = getCart();
        const removed = cart.splice(index, 1)[0];
        saveCart(cart);
        if (removed && window.GilldNotify) window.GilldNotify.toast({ title: 'Piece Removed', message: `${removed.title} removed from your bag.`, type: 'info' });
    }
    function getTotals() {
        const cart = getCart();
        const usdTotal = cart.reduce((sum, item) => sum + (Number(item.price || 0) * Number(item.quantity || 1)), 0);
        const currency = (document.getElementById('chk-currency') && document.getElementById('chk-currency').value) || 'USD';
        return { cart, currency, amount: currency === 'NGN' ? usdTotal * NGN_RATE : usdTotal };
    }
    function renderCheckoutBag() {
        const container = document.getElementById('checkout-bag-items');
        const totalEl = document.getElementById('checkout-total-display');
        const countEl = document.getElementById('bag-count-label');
        const { cart, currency, amount } = getTotals();
        const totalQty = cart.reduce((s, i) => s + Number(i.quantity || 1), 0);
        if (countEl) countEl.innerText = `${totalQty} ${totalQty === 1 ? 'Piece' : 'Pieces'}`;
        if (cart.length === 0) {
            container.innerHTML = '<div class="py-10 text-center text-stone/60"><p class="font-serif text-xl text-obsidian">Your acquisition bag is empty.</p></div>';
            if (totalEl) totalEl.innerText = currency === 'NGN' ? '₦0.00' : '$0.00';
            return;
        }
        container.innerHTML = cart.map((item, idx) => {
            const qty = Number(item.quantity || 1);
            const lineAmt = Number(item.price || 0) * qty * (currency === 'NGN' ? NGN_RATE : 1);
            const formatted = (currency === 'NGN' ? '₦' : '$') + lineAmt.toLocaleString('en-US', { minimumFractionDigits: 2 });
            return `<div class="flex space-x-4 border-b border-stone/10 pb-4"><img src="${item.image_url || '/assets/images/bags/arcadian-crescent.png'}" class="w-16 h-20 object-cover bg-linen" /><div class="flex-1"><h4 class="font-serif text-base text-obsidian">${item.title}</h4><div class="flex items-center justify-between mt-3"><div class="flex items-center border border-stone/20 text-xs"><button type="button" onclick="updateQty(${idx}, -1)" class="px-2 py-0.5">-</button><span class="px-2.5">${qty}</span><button type="button" onclick="updateQty(${idx}, 1)" class="px-2 py-0.5">+</button></div><span class="font-serif text-sm">${formatted}</span></div></div><button type="button" onclick="removeBagItem(${idx})" class="text-stone/40 hover:text-oxblood">&times;</button></div>`;
        }).join('');
        if (totalEl) totalEl.innerText = (currency === 'NGN' ? '₦' : '$') + amount.toLocaleString('en-US', { minimumFractionDigits: 2 });
    }
    function copyTestCard(cardNum, label) {
        if (navigator.clipboard) navigator.clipboard.writeText(cardNum).catch(() => {});
        window.GilldNotify.toast({ title: `${label} Copied`, message: `Test card ${cardNum} copied.`, type: 'info' });
    }
    function initiateFlutterwavePayment() {
        const { cart, currency, amount } = getTotals();
        if (cart.length === 0) return window.GilldNotify.toast({ title: 'Empty Bag', message: 'Add a bag first.', type: 'error' });
        const email = document.getElementById('chk-email').value.trim();
        const name = document.getElementById('chk-name').value.trim();
        const phone = document.getElementById('chk-phone').value.trim();
        if (!email || !name || !phone) return window.GilldNotify.toast({ title: 'Dossier Incomplete', message: 'Fill in name, email, phone, and address.', type: 'error' });
        const txRef = 'GILLD-FLW-' + Date.now();
        FlutterwaveCheckout({
            public_key: flwPublicKey, tx_ref: txRef, amount: Number(amount.toFixed(2)), currency, payment_options: 'card, banktransfer',
            customer: { email, phone_number: phone, name }, customizations: { title: 'GILLD Atelier', description: 'Luxury Leather Acquisition' },
            callback: (r) => completeSandboxOrder(txRef, String(r.transaction_id || txRef)),
            onclose: () => window.GilldNotify.toast({ title: 'Checkout Closed', message: 'Your bag remains reserved.', type: 'info' })
        });
    }
    async function completeSandboxOrder(txRef, flwId) {
        const { cart, currency, amount } = getTotals();
        if (cart.length === 0) return window.GilldNotify.toast({ title: 'Empty Bag', message: 'Add a bag first.', type: 'error' });
        const name = document.getElementById('chk-name').value.trim() || 'Atelier Test Client';
        const email = document.getElementById('chk-email').value.trim() || 'client@maison-gilld.com';
        const phone = document.getElementById('chk-phone').value.trim() || '+1 212 555 0198';
        const address = document.getElementById('chk-address').value.trim() || '42 Mercer Street';
        const city = document.getElementById('chk-city').value.trim() || 'New York';
        const country = document.getElementById('chk-country').value.trim() || 'United States';
        const user = window.GilldAuth ? window.GilldAuth.getUser() : null;
        const res = await fetch('/api/orders', {
            method: 'POST', headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ tx_ref: txRef, flw_transaction_id: flwId, user_id: user ? user.id : null, customer_name: name, customer_email: email, customer_phone: phone, shipping_address: address, city, country, currency, total_amount: Number(amount.toFixed(2)), payment_status: 'paid', payment_provider: 'flutterwave_test', items: cart })
        });
        const data = await res.json();
        localStorage.removeItem('gilld_cart');
        document.getElementById('checkout-workspace').classList.add('hidden');
        document.getElementById('order-confirmed-panel').classList.remove('hidden');
        document.getElementById('conf-order-id').innerText = data.order_id || 'GILLD-ORD';
        document.getElementById('conf-tx-ref').innerText = flwId;
        document.getElementById('conf-destination').innerText = `${name} — ${address}, ${city}, ${country}`;
        document.getElementById('conf-total').innerText = (currency === 'NGN' ? '₦' : '$') + amount.toLocaleString('en-US', { minimumFractionDigits: 2 });
        window.GilldNotify.toast({ title: 'Acquisition Confirmed', message: `Order ${data.order_id} settled and archived.`, type: 'success', duration: 5500 });
    }
    document.addEventListener('DOMContentLoaded', () => {
        renderCheckoutBag();
        fetch('/api/config/public').then(r => r.json()).then(c => { if (c.flutterwave_public_key) { flwPublicKey = c.flutterwave_public_key; document.getElementById('flw-key-label').innerText = flwPublicKey; } }).catch(() => {});
    });
</script>
@endsection
