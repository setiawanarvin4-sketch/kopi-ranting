{{--
    Komponen: Cart Panel Multi-Produk
    Cara pakai: <x-cart-panel :products="$products" />
    Di menu.blade.php, tambahkan komponen ini dan ubah grid produk.
--}}
@props(['products'])

{{-- Floating Cart Button (Mobile) --}}
<div id="cart-fab"
     class="fixed bottom-6 right-6 z-50 lg:hidden"
     style="display:none;">
    <button onclick="openCartDrawer()"
            class="relative w-14 h-14 bg-brand-orange rounded-full shadow-xl shadow-brand-orange/40
                   flex items-center justify-center text-white
                   hover:bg-brand-orange-dk transition-all duration-200 active:scale-95">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <span id="fab-count"
              class="absolute -top-1 -right-1 w-5 h-5 bg-white text-brand-orange text-[10px]
                     font-black rounded-full flex items-center justify-center border-2 border-brand-orange">
            0
        </span>
    </button>
</div>

{{-- Cart Drawer (Desktop: sticky sidebar | Mobile: bottom sheet) --}}
<div id="cart-drawer"
     class="fixed inset-0 z-[90] lg:hidden
            opacity-0 pointer-events-none transition-all duration-300">
    <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" onclick="closeCartDrawer()"></div>
    <div id="cart-sheet"
         class="absolute bottom-0 left-0 right-0 bg-white rounded-t-3xl
                translate-y-full transition-transform duration-400 ease-out
                max-h-[90vh] flex flex-col overflow-hidden">
        {{-- Handle --}}
        <div class="flex justify-center pt-3 pb-1">
            <div class="w-10 h-1 bg-gray-200 rounded-full"></div>
        </div>
        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
            <h3 class="font-bold text-brand-black text-lg">Pesanan Kamu</h3>
            <button onclick="closeCartDrawer()" class="text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="overflow-y-auto flex-1" id="cart-sheet-items"></div>
        <div id="cart-sheet-footer" class="flex-shrink-0 px-5 pb-6 pt-4 border-t border-gray-100 bg-white"></div>
    </div>
</div>

{{-- WhatsApp Order Modal --}}
<div id="wa-modal"
     class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center p-0 sm:p-4
            opacity-0 pointer-events-none transition-all duration-300">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeWaModal()"></div>
    <div id="wa-modal-card"
         class="relative w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl
                translate-y-full sm:translate-y-6 sm:scale-95 opacity-0
                transition-all duration-400 ease-out
                max-h-[90vh] overflow-y-auto flex flex-col">

        {{-- Header --}}
        <div class="sticky top-0 bg-white rounded-t-3xl border-b border-gray-100 px-6 py-4 flex-shrink-0">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-brand-orange/10 rounded-2xl flex items-center justify-center">
                        <svg class="w-5 h-5 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-brand-black text-base">Detail Pengiriman</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Lengkapi data sebelum memesan</p>
                    </div>
                </div>
                <button onclick="closeWaModal()"
                        class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 hover:bg-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="px-6 py-5 space-y-5">

            {{-- Ringkasan pesanan --}}
            <div class="bg-brand-cream rounded-2xl p-4">
                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-3">Ringkasan Pesanan</p>
                <div id="wa-order-summary" class="space-y-2"></div>
            </div>

            {{-- Metode --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Metode Pengambilan</label>
                <div class="grid grid-cols-2 gap-3">
                    <label class="method-wa-opt cursor-pointer">
                        <input type="radio" name="wa_method" value="delivery" class="sr-only" checked onchange="handleWaMethod()">
                        <div class="method-wa-card border-2 border-brand-orange bg-brand-orange/5 rounded-2xl p-4 flex flex-col items-center gap-2 transition-all duration-200">
                            <svg class="w-6 h-6 text-brand-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                            </svg>
                            <div class="text-center">
                                <p class="font-bold text-sm text-brand-black">Diantar</p>
                                <p class="text-[10px] text-gray-400">+ Ongkir</p>
                            </div>
                        </div>
                    </label>
                    <label class="method-wa-opt cursor-pointer">
                        <input type="radio" name="wa_method" value="pickup" class="sr-only" onchange="handleWaMethod()">
                        <div class="method-wa-card border-2 border-gray-200 bg-white rounded-2xl p-4 flex flex-col items-center gap-2 transition-all duration-200">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <div class="text-center">
                                <p class="font-bold text-sm text-brand-black">Ambil Sendiri</p>
                                <p class="text-[10px] text-gray-400">Gratis ongkir</p>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            {{-- Nama --}}
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">
                    Nama Pemesan <span class="text-red-400">*</span>
                </label>
                <input type="text" id="wa-name"
                       placeholder="Contoh: Andi Pratama"
                       oninput="waRecalc()"
                       class="w-full border-2 border-gray-100 rounded-2xl px-4 py-3 text-sm bg-gray-50 focus:bg-white
                              focus:outline-none focus:border-brand-orange transition-colors duration-200">
            </div>

            {{-- Alamat (conditional) --}}
            <div id="wa-delivery-fields">
                <div class="mb-4">
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">
                        Alamat Pengiriman <span class="text-red-400">*</span>
                    </label>
                    <textarea id="wa-address" rows="2"
                              placeholder="Jl. Melati No. 10, Bengkulu"
                              oninput="waRecalc()"
                              class="w-full border-2 border-gray-100 rounded-2xl px-4 py-3 text-sm bg-gray-50 focus:bg-white
                                     focus:outline-none focus:border-brand-orange transition-colors duration-200 resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Jarak dari Toko (km)</label>
                    <div class="relative">
                        <input type="number" id="wa-dist" placeholder="0"
                               min="0" max="50" step="0.5"
                               oninput="waRecalc()"
                               class="w-full border-2 border-gray-100 rounded-2xl pl-4 pr-12 py-3 text-sm bg-gray-50 focus:bg-white
                                      focus:outline-none focus:border-brand-orange transition-colors duration-200">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs text-gray-400">km</span>
                    </div>
                    <div class="flex gap-2 flex-wrap mt-2">
                        @foreach([['0–2 km', '5rb'], ['3–5 km', '10rb'], ['>5 km', '15rb']] as $o)
                        <span class="text-[10px] bg-brand-cream border border-brand-cream-dk text-gray-500 px-2.5 py-1 rounded-full">
                            {{ $o[0] }} → Rp {{ $o[1] }}
                        </span>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Rincian Biaya --}}
            <div class="bg-gradient-to-br from-gray-50 to-brand-cream rounded-2xl p-5 border border-brand-cream-dk">
                <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-4">Rincian Biaya</p>
                <div id="wa-cost-rows" class="space-y-3 text-sm"></div>
                <div class="h-px bg-brand-cream-dk my-3"></div>
                <div class="flex items-baseline justify-between">
                    <span class="font-bold text-brand-black">Total Bayar</span>
                    <span id="wa-grand-total" class="font-black text-brand-orange text-2xl">Rp 0</span>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="sticky bottom-0 bg-white border-t border-gray-100 px-6 py-5 flex-shrink-0">
            <button id="wa-send-btn" onclick="sendToWhatsApp()"
                    class="w-full flex items-center justify-center gap-3
                           bg-green-500 hover:bg-green-600 active:scale-[0.98]
                           text-white font-bold text-sm py-4 rounded-2xl
                           transition-all duration-200 shadow-lg shadow-green-500/30
                           disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    <path d="M12 0C5.373 0 0 5.373 0 12c0 2.132.558 4.13 1.533 5.863L0 24l6.318-1.508A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.011-1.378l-.36-.213-3.75.895.952-3.665-.234-.376A9.796 9.796 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182c5.421 0 9.818 4.396 9.818 9.818 0 5.421-4.397 9.818-9.818 9.818z"/>
                </svg>
                Pesan via WhatsApp
            </button>
            <p class="text-center text-[11px] text-gray-400 mt-2">Pastikan data sudah benar sebelum memesan</p>
        </div>
    </div>
</div>

{{-- ═══ JAVASCRIPT CART ENGINE ═══ --}}
<script>
(function () {
    'use strict';

    // ── State ────────────────────────────────────────────────
    window.KR = {
        cart: {},       // { productId: { name, price, qty, emoji } }
        waNumber: '6281234567890',
    };

    // ── Helpers ──────────────────────────────────────────────
    function fmtRupiah(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function getOngkir(km) {
        if (!km || km <= 0) return 0;
        if (km <= 2)  return 5000;
        if (km <= 5)  return 10000;
        return 15000;
    }

    function cartTotal() {
        return Object.values(KR.cart).reduce((s, i) => s + i.price * i.qty, 0);
    }

    function cartCount() {
        return Object.values(KR.cart).reduce((s, i) => s + i.qty, 0);
    }

    // ── Add / Update / Remove ────────────────────────────────
    window.addToCart = function (id, name, price, emoji, stock) {
        if (KR.cart[id]) {
            // Tambah qty jika sudah ada
            if (KR.cart[id].qty < stock) KR.cart[id].qty++;
        } else {
            KR.cart[id] = { name, price, qty: 1, emoji: emoji || '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h1a4 4 0 010 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8zm5-4h.01M11 4h.01"/></svg>', stock };
        }
        updateAll();
    };

    window.removeFromCart = function (id) {
        delete KR.cart[id];
        updateAll();
    };

    window.changeCartQty = function (id, delta) {
        if (!KR.cart[id]) return;
        const newQty = KR.cart[id].qty + delta;
        if (newQty <= 0) {
            delete KR.cart[id];
        } else if (newQty <= KR.cart[id].stock) {
            KR.cart[id].qty = newQty;
        }
        updateAll();
    };

    // ── Update All UI ────────────────────────────────────────
    function updateAll() {
        updateProductCards();
        updateCartBadge();
        updateWaSummary();
    }

    function updateProductCards() {
        // Update setiap card produk yang ada di halaman
        document.querySelectorAll('[data-product-id]').forEach(card => {
            const id    = card.dataset.productId;
            const item  = KR.cart[id];
            const addBtn  = card.querySelector('[data-add-btn]');
            const qtyWrap = card.querySelector('[data-qty-wrap]');
            const qtyNum  = card.querySelector('[data-qty-num]');

            if (item) {
                card.classList.add('ring-2', 'ring-brand-orange', 'ring-offset-1');
                if (addBtn)  addBtn.classList.add('hidden');
                if (qtyWrap) qtyWrap.classList.remove('hidden');
                if (qtyNum)  qtyNum.textContent = item.qty;
            } else {
                card.classList.remove('ring-2', 'ring-brand-orange', 'ring-offset-1');
                if (addBtn)  addBtn.classList.remove('hidden');
                if (qtyWrap) qtyWrap.classList.add('hidden');
            }
        });
    }

    function updateCartBadge() {
        const count = cartCount();
        // FAB
        const fab      = document.getElementById('cart-fab');
        const fabCount = document.getElementById('fab-count');
        if (fab)      fab.style.display = count > 0 ? 'block' : 'none';
        if (fabCount) fabCount.textContent = count > 9 ? '9+' : count;

        // Desktop sticky bar
        const stickyCount = document.getElementById('sticky-cart-count');
        const stickyTotal = document.getElementById('sticky-cart-total');
        const stickyBar   = document.getElementById('sticky-cart-bar');
        if (stickyCount) stickyCount.textContent = count;
        if (stickyTotal) stickyTotal.textContent  = fmtRupiah(cartTotal());
        if (stickyBar)   stickyBar.style.display  = count > 0 ? 'flex' : 'none';
    }

    // ── WA Modal ─────────────────────────────────────────────
    window.openWaModal = function () {
        if (cartCount() === 0) return;
        populateWaModal();

        const modal = document.getElementById('wa-modal');
        const card  = document.getElementById('wa-modal-card');
        modal.classList.remove('opacity-0', 'pointer-events-none');
        setTimeout(() => {
            card.classList.remove('translate-y-full', 'sm:translate-y-6', 'sm:scale-95', 'opacity-0');
            card.classList.add('translate-y-0', 'sm:scale-100', 'opacity-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    };

    window.closeWaModal = function () {
        const modal = document.getElementById('wa-modal');
        const card  = document.getElementById('wa-modal-card');
        card.classList.add('translate-y-full', 'opacity-0');
        card.classList.remove('translate-y-0', 'opacity-100');
        setTimeout(() => {
            modal.classList.add('opacity-0', 'pointer-events-none');
            document.body.style.overflow = '';
        }, 350);
    };

    function populateWaModal() {
        // Summary
        const sumEl = document.getElementById('wa-order-summary');
        if (sumEl) {
            sumEl.innerHTML = Object.entries(KR.cart).map(([id, item]) =>
                `<div class="flex items-center justify-between text-sm">
                    <span class="text-brand-black font-medium flex items-center gap-2">
                        <span>${item.emoji}</span>${item.name} ×${item.qty}
                    </span>
                    <span class="text-brand-orange font-semibold">${fmtRupiah(item.price * item.qty)}</span>
                </div>`
            ).join('');
        }

        // Reset form
        const nameEl = document.getElementById('wa-name');
        const addrEl = document.getElementById('wa-address');
        const distEl = document.getElementById('wa-dist');
        if (nameEl) nameEl.value = '';
        if (addrEl) addrEl.value = '';
        if (distEl) distEl.value = '';

        // Reset method
        const deliveryRadio = document.querySelector('input[name="wa_method"][value="delivery"]');
        if (deliveryRadio) deliveryRadio.checked = true;
        handleWaMethod();
        waRecalc();
    }

    // ── WA Form Logic ────────────────────────────────────────
    window.handleWaMethod = function () {
        const method     = document.querySelector('input[name="wa_method"]:checked')?.value || 'delivery';
        const fields     = document.getElementById('wa-delivery-fields');
        const cards      = document.querySelectorAll('.method-wa-card');
        const radios     = document.querySelectorAll('input[name="wa_method"]');

        radios.forEach((radio, i) => {
            const card = cards[i];
            if (!card) return;
            if (radio.checked) {
                card.classList.replace('border-gray-200', 'border-brand-orange');
                card.classList.add('bg-brand-orange/5');
                card.classList.remove('bg-white');
            } else {
                card.classList.replace('border-brand-orange', 'border-gray-200');
                card.classList.remove('bg-brand-orange/5');
                card.classList.add('bg-white');
            }
        });

        if (fields) {
            fields.style.display = method === 'delivery' ? '' : 'none';
        }
        waRecalc();
    };

    window.waRecalc = function () {
        const method   = document.querySelector('input[name="wa_method"]:checked')?.value || 'delivery';
        const km       = parseFloat(document.getElementById('wa-dist')?.value) || 0;
        const subtotal = cartTotal();
        const ongkir   = method === 'delivery' ? getOngkir(km) : 0;
        const total    = subtotal + ongkir;

        // Cost rows
        const rowsEl = document.getElementById('wa-cost-rows');
        if (rowsEl) {
            let rows = Object.entries(KR.cart).map(([, item]) =>
                `<div class="flex justify-between text-sm">
                    <span class="text-gray-500">${item.emoji} ${item.name} ×${item.qty}</span>
                    <span class="font-medium text-brand-black">${fmtRupiah(item.price * item.qty)}</span>
                </div>`
            ).join('');
            if (method === 'delivery') {
                rows += `<div class="flex justify-between text-sm">
                    <span class="text-gray-500"><svg class="w-4 h-4 inline text-orange-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg> Ongkir (${km || '–'} km)</span>
                    <span class="font-medium text-brand-black">${fmtRupiah(ongkir)}</span>
                </div>`;
            }
            rowsEl.innerHTML = rows;
        }

        // Grand total
        const gtEl = document.getElementById('wa-grand-total');
        if (gtEl) gtEl.textContent = fmtRupiah(total);

        // Validate button
        const nameVal = document.getElementById('wa-name')?.value.trim() || '';
        const addrVal = document.getElementById('wa-address')?.value.trim() || '';
        const valid   = nameVal && (method === 'pickup' || addrVal);
        const btn     = document.getElementById('wa-send-btn');
        if (btn) btn.disabled = !valid;
    };

    // ── Send to WhatsApp ──────────────────────────────────────
    window.sendToWhatsApp = function () {
        const method  = document.querySelector('input[name="wa_method"]:checked')?.value || 'delivery';
        const name    = document.getElementById('wa-name')?.value.trim() || '';
        const address = document.getElementById('wa-address')?.value.trim() || '';
        const km      = parseFloat(document.getElementById('wa-dist')?.value) || 0;
        const subtotal = cartTotal();
        const ongkir  = method === 'delivery' ? getOngkir(km) : 0;
        const total   = subtotal + ongkir;
        const metode  = method === 'delivery' ? 'Diantar ke Rumah' : 'Ambil di Tempat';

        if (!name) { alert('Nama pemesan belum diisi!'); return; }
        if (method === 'delivery' && !address) { alert('Alamat belum diisi!'); return; }

        let msg = `Halo, saya ingin pesan: <svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>\n`;
        msg += `━━━━━━━━━━━━━━━━━━\n`;
        Object.values(KR.cart).forEach(item => {
            msg += `• *${item.name}* ×${item.qty} = ${fmtRupiah(item.price * item.qty)}\n`;
        });
        msg += `\n<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg> *Detail Pesanan:*\n`;
        msg += `Metode  : ${metode}\n`;
        msg += `Nama    : ${name}\n`;
        if (method === 'delivery') {
            msg += `Alamat  : ${address}\n`;
            msg += `Jarak   : ${km} km dari toko\n`;
        }
        msg += `\n<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> *Rincian Biaya:*\n`;
        Object.values(KR.cart).forEach(item => {
            msg += `${item.name} ×${item.qty}: ${fmtRupiah(item.price * item.qty)}\n`;
        });
        if (method === 'delivery') {
            msg += `Ongkir (${km} km): ${fmtRupiah(ongkir)}\n`;
        }
        msg += `━━━━━━━━━━━━━━━━━━\n`;
        msg += `*Total Bayar: ${fmtRupiah(total)}* <svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h1a4 4 0 010 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8zm5-4h.01M11 4h.01"/></svg>\n\nTerima kasih! <svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>`;

        window.open(`https://wa.me/${KR.waNumber}?text=${encodeURIComponent(msg)}`, '_blank');
    };

    // ── Cart Drawer (Mobile) ──────────────────────────────────
    window.openCartDrawer  = function () {
        const drawer = document.getElementById('cart-drawer');
        const sheet  = document.getElementById('cart-sheet');
        if (!drawer) return;
        drawer.classList.remove('opacity-0', 'pointer-events-none');
        setTimeout(() => sheet.classList.replace('translate-y-full', 'translate-y-0'), 10);
        document.body.style.overflow = 'hidden';
    };

    window.closeCartDrawer = function () {
        const drawer = document.getElementById('cart-drawer');
        const sheet  = document.getElementById('cart-sheet');
        if (!sheet) return;
        sheet.classList.replace('translate-y-0', 'translate-y-full');
        setTimeout(() => {
            drawer.classList.add('opacity-0', 'pointer-events-none');
            document.body.style.overflow = '';
        }, 350);
    };

    // ── Escape key ───────────────────────────────────────────
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') { closeWaModal(); closeCartDrawer(); }
    });

})();
</script>

<style>
/* WA Modal card transition */
#wa-modal-card {
    transition: transform 0.38s cubic-bezier(0.34, 1.3, 0.64, 1),
                opacity 0.3s ease;
}
/* Cart sheet */
#cart-sheet { transition: transform 0.38s cubic-bezier(0.4,0,0.2,1); }
/* Method cards */
.method-wa-card { transition: border-color 0.2s, background 0.2s; }
</style>