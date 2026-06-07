@extends('layouts.app')
@section('title', 'Promo')

@section('content')

<section class="relative bg-[#0D0D0D] overflow-hidden" style="height:280px;">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=1920&q=80"
             alt="Promo" class="w-full h-full object-cover opacity-20">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-[#0D0D0D]/50 to-[#0D0D0D]"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 h-full flex flex-col justify-end pb-10">
        <span class="text-[#E8591A] text-xs font-bold uppercase tracking-[0.25em] mb-2">— Penawaran Terbatas</span>
        <h1 class="font-bold text-5xl text-white" style="font-family:'Cormorant Garamond',serif;">
            Promo <em class="not-italic text-[#E8591A]">Spesial</em>
        </h1>
    </div>
</section>

<section class="py-16 bg-[#FAF6F1] min-h-screen">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        @if($promos->isEmpty())
        <div class="py-24 text-center">
            <div class="w-12 h-12 rounded-2xl bg-[#E8591A]/10 flex items-center justify-center mb-4"><svg class="w-6 h-6 text-[#E8591A]"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg></p>
            <p class="font-bold text-2xl text-[#0D0D0D] mb-2"
               style="font-family:'Cormorant Garamond',serif;">Promo Segera Hadir</p>
            <p class="text-[#6B6B6B] text-sm">Pantau terus halaman ini untuk penawaran spesial.</p>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($promos as $i => $promo)
            <article class="group bg-white rounded-3xl overflow-hidden border border-[#F0E9DF]
                            hover:shadow-2xl hover:-translate-y-1 transition-all duration-400"
                     data-aos="fade-up" data-aos-delay="{{ ($i % 3) * 80 }}">

                {{-- Gambar --}}
                <div class="relative overflow-hidden aspect-video bg-[#FAF6F1]">
                    @if($promo->image)
                    <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <div class="w-full h-full flex items-center justify-center"><svg class="w-8 h-8 text-[#E8591A]"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg></div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent
                                opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                    @if($promo->discount_label)
                    <div class="absolute top-4 left-4">
                        <span class="font-black text-sm bg-[#E8591A] text-white px-4 py-2 rounded-full shadow-lg"
                              style="transform:rotate(-2deg);display:inline-block;">
                            {{ $promo->discount_label }}
                        </span>
                    </div>
                    @endif
                </div>

                {{-- Konten --}}
                <div class="p-6">
                    <h3 class="font-bold text-xl text-[#0D0D0D] mb-2 group-hover:text-[#E8591A]
                               transition-colors duration-300"
                        style="font-family:'Cormorant Garamond',serif;">{{ $promo->title }}</h3>

                    @if($promo->description)
                    <p class="text-[#6B6B6B] text-sm leading-relaxed mb-4">{{ $promo->description }}</p>
                    @endif

                    {{-- Info produk jika ada --}}
                    @if($promo->product)
                    <div class="flex items-center justify-between bg-[#FAF6F1] rounded-2xl px-4 py-3 mb-4 border border-[#F0E9DF]">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $promo->product->image_url }}" alt="{{ $promo->product->name }}"
                                 class="w-10 h-10 rounded-xl object-cover flex-shrink-0 border border-[#F0E9DF]"
                                 onerror="this.style.display='none'">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-[#0D0D0D] truncate">{{ $promo->product->name }}</p>
                                <div class="flex items-center gap-2">
                                    @if($promo->promo_price || $promo->discount_percent)
                                    <p class="text-xs text-gray-400 line-through">{{ $promo->product->formatted_price }}</p>
                                    <p class="text-xs text-[#E8591A] font-bold">Rp {{ number_format($promo->final_price, 0, ',', '.') }}</p>
                                    @if($promo->discount_percent)
                                    <span class="text-[9px] bg-[#E8591A] text-white px-1.5 py-0.5 rounded-full font-bold">-{{ $promo->discount_percent }}%</span>
                                    @endif
                                    @else
                                    <p class="text-xs text-[#E8591A] font-semibold">{{ $promo->product->formatted_price }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="flex items-center justify-between pt-4 border-t border-[#F0E9DF]">
                        <div class="flex items-center gap-2 text-xs text-green-600 font-medium">
                            <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                            Promo Aktif
                        </div>

                        {{-- Tombol --}}
                        @if($promo->product)
                        <button onclick="promoAddToCart(
                                    '{{ $promo->product->id }}',
                                    '{{ addslashes($promo->product->name) }} (Promo)',
                                    {{ $promo->final_price }},
                                    {{ $promo->product->price_ice ?? 'null' }},
                                    'kopi',
                                    {{ $promo->product->stock }},
                                    {{ $promo->product->has_ice_hot ? 'true' : 'false' }}
                                )"
                                class="inline-flex items-center gap-2 text-xs font-bold
                                       bg-[#E8591A] text-white px-5 py-2.5 rounded-full
                                       hover:bg-[#C44A10] transition-colors duration-200 shadow-sm
                                       active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            Tambah ke Keranjang
                        </button>
                        @else
                        <a href="{{ route('menu') }}"
                           class="inline-flex items-center gap-2 text-xs font-bold
                                  bg-[#E8591A] text-white px-5 py-2.5 rounded-full
                                  hover:bg-[#C44A10] transition-colors duration-200 shadow-sm">
                            Lihat Menu
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
            </article>
            @endforeach
        </div>
        @endif

        {{-- WA Box --}}
        <div class="mt-16 text-center">
            <div class="inline-flex items-center gap-4 bg-white rounded-3xl px-8 py-6 shadow-sm border border-[#F0E9DF]">
                <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                </div>
                <div class="text-left">
                    <p class="font-bold text-[#0D0D0D] text-sm">Ingin tahu promo terbaru?</p>
                    <p class="text-[#6B6B6B] text-xs mt-0.5">Hubungi kami via WhatsApp</p>
                </div>
                <a href="https://wa.me/{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}?text=Halo%2C%20ada%20promo%20apa%20hari%20ini%3F"
                   target="_blank"
                   class="bg-green-500 hover:bg-green-600 text-white text-xs font-bold px-5 py-3 rounded-2xl transition-colors whitespace-nowrap">
                    Tanya Promo
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ═══ PROMO CART DETAIL MODAL ═══ --}}
<div id="promo-cart-modal"
     style="display:none;"
     class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closePromoCartModal()"></div>
    <div id="promo-cart-card"
         class="relative w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl max-h-[85vh] overflow-y-auto"
         style="transform:translateY(100%);transition:transform .4s cubic-bezier(0.34,1.3,0.64,1);">

        {{-- Handle --}}
        <div class="sm:hidden flex justify-center pt-3 pb-1">
            <div class="w-10 h-1 bg-gray-200 rounded-full"></div>
        </div>

        {{-- Header --}}
        <div class="sticky top-0 bg-white px-5 py-4 border-b border-gray-100 flex items-center justify-between z-10">
            <div>
                <p class="font-bold text-[#0D0D0D]">Keranjang Kamu</p>
                <p class="text-xs text-gray-400 mt-0.5"><span id="modal-cart-count">0</span> item dipilih</p>
            </div>
            <button onclick="closePromoCartModal()"
                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200 transition-colors">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Items --}}
        <div id="promo-cart-items" class="px-5 py-4 space-y-3"></div>

        {{-- Total --}}
        <div class="sticky bottom-0 bg-white border-t border-gray-100 px-5 py-4">
            <div class="flex justify-between items-center mb-4">
                <span class="font-bold text-[#0D0D0D]">Total Bayar</span>
                <span id="modal-cart-total" class="font-black text-[#E8591A] text-xl">Rp 0</span>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('menu') }}"
                   class="flex items-center justify-center gap-2 text-sm font-semibold
                          border-2 border-[#E8591A] text-[#E8591A] py-3 rounded-2xl
                          hover:bg-[#E8591A]/5 transition-colors">
                    + Tambah Menu
                </a>
                <button onclick="closePromoCartModal(); openPromoWaModal();"
                        class="flex items-center justify-center gap-2 text-sm font-bold
                               bg-[#E8591A] hover:bg-[#C44A10] text-white py-3 rounded-2xl
                               transition-colors shadow-lg shadow-[#E8591A]/30">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                    Pesan via WA
                </button>
            </div>
            <button onclick="clearPromoCart()"
                    class="w-full mt-2 text-xs text-gray-400 hover:text-red-500 transition-colors py-1">
                Hapus Semua Item
            </button>
        </div>
    </div>
</div>

{{-- ═══ STICKY CART BAR ═══ --}}
<div id="promo-cart-bar" style="display:none;"
     class="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-[#F0E9DF] shadow-2xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-3 gap-3">
            <div class="flex items-center gap-2.5 cursor-pointer" onclick="openPromoCartModal()">
                <div class="relative flex-shrink-0">
                    <div class="w-9 h-9 bg-[#E8591A]/10 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <span id="promo-cart-badge"
                          class="absolute -top-1 -right-1 w-4 h-4 bg-[#E8591A] text-white text-[9px]
                                 font-black rounded-full flex items-center justify-center border border-white">0</span>
                </div>
                <div>
                    <p class="font-bold text-xs text-[#0D0D0D]">
                        <span id="promo-cart-count">0</span> item dipilih
                    </p>
                    <p class="text-[10px] text-gray-400">
                        Total: <span id="promo-cart-total" class="font-bold text-[#E8591A]">Rp 0</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('menu') }}"
                   class="text-xs font-semibold text-[#E8591A] border border-[#E8591A] px-4 py-2.5 rounded-xl hover:bg-[#E8591A]/5 transition-colors">
                    + Tambah Menu
                </a>
                <button onclick="openPromoWaModal()"
                        class="flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10]
                               text-white font-bold text-xs px-4 py-2.5 rounded-xl
                               active:scale-95 transition-all shadow-lg shadow-[#E8591A]/30">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                    Pesan via WhatsApp
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ═══ PROMO WA MODAL ═══ --}}
<div id="promo-wa-modal"
     style="display:none;"
     class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closePromoWaModal()"></div>
    <div id="promo-wa-card"
         class="relative w-full sm:max-w-lg bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl
                max-h-[92vh] overflow-y-auto flex flex-col"
         style="transform:translateY(100%);transition:transform .4s cubic-bezier(0.34,1.3,0.64,1);">

        <div class="sm:hidden flex justify-center pt-3 pb-1 flex-shrink-0">
            <div class="w-10 h-1 bg-gray-200 rounded-full"></div>
        </div>

        {{-- Header --}}
        <div class="sticky top-0 bg-white rounded-t-3xl border-b border-gray-100 px-5 py-4 flex-shrink-0 z-10">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-[#E8591A]/10 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-bold text-[#0D0D0D] text-sm">Detail Pesanan</p>
                        <p class="text-[10px] text-gray-400">Lengkapi data pengiriman</p>
                    </div>
                </div>
                <button onclick="closePromoWaModal()"
                        class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto">
            <div class="px-5 py-5 space-y-4">

                {{-- Summary --}}
                <div class="bg-[#FAF6F1] rounded-2xl p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-3">Pesanan</p>
                    <div id="pwa-summary" class="space-y-2"></div>
                    <div class="mt-3 pt-3 border-t border-[#F0E9DF] flex justify-between">
                        <span class="text-sm font-semibold text-[#0D0D0D]">Subtotal</span>
                        <span id="pwa-subtotal" class="font-black text-[#E8591A] text-base">Rp 0</span>
                    </div>
                </div>

                {{-- Metode Kirim --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Metode</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="pwa_method" value="delivery" class="sr-only"
                                   checked onchange="handlePwaMethod()">
                            <div id="pwa-card-delivery"
                                 class="flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2
                                        border-[#E8591A] bg-[#E8591A]/5 transition-all">
                                <svg class="w-5 h-5 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"/>
                                </svg>
                                <p class="font-bold text-xs text-[#0D0D0D]">Diantar</p>
                                <p class="text-[9px] text-gray-400">+ Ongkir</p>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="pwa_method" value="pickup" class="sr-only"
                                   onchange="handlePwaMethod()">
                            <div id="pwa-card-pickup"
                                 class="flex flex-col items-center gap-1.5 p-3 rounded-2xl border-2
                                        border-gray-200 bg-white hover:border-[#E8591A]/40 transition-all">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                <p class="font-bold text-xs text-[#0D0D0D]">Ambil Sendiri</p>
                                <p class="text-[9px] text-gray-400">Gratis</p>
                            </div>
                        </label>
                    </div>
                </div>

                {{-- Nama --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                        Nama <span class="text-red-400">*</span>
                    </label>
                    <input type="text" id="pwa-name" placeholder="Nama pemesan"
                           oninput="pwaRecalc()"
                           class="w-full border-2 border-gray-100 rounded-xl px-4 py-2.5 text-sm bg-gray-50
                                  focus:bg-white focus:outline-none focus:border-[#E8591A] transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                        No. HP <span class="text-red-400">*</span>
                    </label>
                    <input type="tel" id="pwa-phone" placeholder="08xxxxxxxxxx"
                           inputmode="numeric"
                           oninput="this.value=this.value.replace(/[^0-9+]/g,''); pwaRecalc();"
                        class="w-full border-2 border-gray-100 rounded-xl px-4 py-2.5 text-sm bg-gray-50
                                focus:bg-white focus:outline-none focus:border-[#E8591A] transition-colors">
                </div>

                {{-- Alamat + Jarak Promo --}}
                    <div id="pwa-delivery-fields">

                            <button type="button" id="pwa-btn-detect-gps"
                                    onclick="detectLocationPwaNew()"
                                    class="w-full flex items-center justify-center gap-2 py-3.5 px-4
                                           bg-blue-50 hover:bg-blue-100 border-2 border-blue-200
                                           text-blue-700 font-semibold text-sm rounded-xl transition-all">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span id="pwa-btn-detect-gps-text">Klik untuk Deteksi Lokasi GPS</span>
                            </button>

                            <div id="pwa-auto-result" class="hidden mt-3 bg-green-50 border border-green-200 rounded-xl p-4">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="flex items-start gap-2 flex-1 min-w-0">
                                        <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        </svg>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-green-800">Lokasi Terdeteksi</p>
                                            <p id="pwa-auto-address-display" class="text-[10px] text-green-600 mt-0.5 leading-relaxed"></p>
                                            <p id="pwa-auto-distance-display" class="text-xs font-bold text-green-800 mt-1"></p>
                                        </div>
                                    </div>
                                    <button onclick="resetPwaAutoLocation()"
                                            class="text-[10px] text-gray-400 hover:text-red-500 transition-colors flex-shrink-0">
                                        Ulang
                                    </button>
                                </div>
                            </div>


                        {{-- Hidden fields --}}
                        <input type="hidden" id="pwa-address" value="">
                        <input type="hidden" id="pwa-dist" value="0">

                        {{-- Estimasi --}}
                        <div id="pwa-estimasi-box" class="hidden mt-3 flex items-center gap-2 bg-blue-50 border border-blue-100 rounded-xl px-3 py-2.5">
                            <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="text-[10px] text-blue-500 font-medium uppercase tracking-wide">Estimasi Tiba</p>
                                <p id="pwa-estimasi-text" class="text-xs font-bold text-blue-800">-</p>
                            </div>
                        </div>
                    </div>

                    {{-- Patokan Rumah --}}
                    <div id="pwa-patokan-wrap" class="mt-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                            Patokan Rumah <span class="text-red-400">*</span>
                        </label>
                        <input type="text" id="pwa-patokan"
                               oninput="pwaRecalc()"
                               placeholder="Contoh: Depan Masjid, sebelah warung Pak Budi..."
                               class="w-full border-2 border-gray-100 rounded-xl px-4 py-2.5 text-sm bg-gray-50
                                      focus:bg-white focus:outline-none focus:border-[#E8591A] transition-colors">
                    </div>

        {{-- Pembayaran Wajib QRIS --}}
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4">
                    <div class="flex items-start gap-3 mb-3">
                        <div class="w-8 h-8 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-sm text-blue-800">Pembayaran via QRIS</p>
                            <p class="text-[10px] text-blue-600 mt-0.5 leading-relaxed">
                                Semua pesanan wajib dibayar via QRIS terlebih dahulu sebelum diproses oleh barista kami.
                            </p>
                        </div>
                    </div>
                    <div class="flex justify-center mb-3">
                        @php $qrisImg = \App\Models\Setting::get('qris_image'); @endphp
                        @if($qrisImg && file_exists(public_path('images/' . $qrisImg)))
                        <img src="{{ asset('images/' . $qrisImg) }}" alt="QRIS Kopi Ranting"
                             class="w-44 h-44 object-contain rounded-2xl border-2 border-blue-200 bg-white p-2">
                        @else
                        <div class="w-44 h-44 rounded-2xl border-2 border-dashed border-blue-200
                                    bg-white flex flex-col items-center justify-center gap-2">
                            <svg class="w-10 h-10 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                            <p class="text-[10px] text-blue-300 text-center px-3">
                                QRIS belum diupload<br>di Admin Settings
                            </p>
                        </div>
                        @endif
                    </div>
                    <div class="bg-white rounded-xl p-3 border border-blue-100">
                        <p class="text-[10px] font-bold text-blue-700 mb-2">Cara Pembayaran:</p>
                        <div class="space-y-1.5 text-[10px] text-blue-600">
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 bg-blue-100 rounded-full flex items-center justify-center text-[9px] font-bold flex-shrink-0">1</span>
                                Scan QR Code di atas
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 bg-blue-100 rounded-full flex items-center justify-center text-[9px] font-bold flex-shrink-0">2</span>
                                Masukkan nominal sesuai total
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 bg-blue-100 rounded-full flex items-center justify-center text-[9px] font-bold flex-shrink-0">3</span>
                                Screenshot bukti pembayaran
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="w-4 h-4 bg-blue-100 rounded-full flex items-center justify-center text-[9px] font-bold flex-shrink-0">4</span>
                                Klik Pesan via WhatsApp + lampirkan bukti
                            </div>
                        </div>
                    </div>
                </div>

        

                {{-- Rincian Biaya --}}
                <div class="bg-gradient-to-br from-gray-50 to-[#FAF6F1] rounded-2xl p-4 border border-[#F0E9DF]">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-3">Rincian Biaya</p>
                    <div id="pwa-cost-rows" class="space-y-2 text-sm"></div>
                    <div class="h-px bg-[#F0E9DF] my-3"></div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-bold text-[#0D0D0D] text-sm">Total Bayar</span>
                        <span id="pwa-grand-total" class="font-black text-[#E8591A] text-xl">Rp 0</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Footer --}}
        <div class="sticky bottom-0 bg-white border-t border-gray-100 px-5 py-4 flex-shrink-0">
            <button id="pwa-send-btn" onclick="sendPromoWhatsApp()"
                    disabled
                    class="w-full flex items-center justify-center gap-2.5
                           bg-green-500 hover:bg-green-600 text-white font-bold text-sm
                           py-3.5 rounded-2xl transition-all active:scale-[0.98]
                           shadow-lg shadow-green-500/30
                           disabled:opacity-50 disabled:cursor-not-allowed">
                <svg class="w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    <path d="M12 0C5.373 0 0 5.373 0 12c0 2.132.558 4.13 1.533 5.863L0 24l6.318-1.508A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.011-1.378l-.36-.213-3.75.895.952-3.665-.234-.376A9.796 9.796 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182c5.421 0 9.818 4.396 9.818 9.818 0 5.421-4.397 9.818-9.818 9.818z"/>
                </svg>
                Pesan via WhatsApp
            </button>
            <p class="text-center text-[10px] text-gray-400 mt-2">Pastikan data sudah benar sebelum memesan</p>
        </div>
    </div>
</div>

{{-- ═══ ICE/HOT MODAL ═══ --}}
<div id="promo-ih-modal"
     class="fixed inset-0 z-[110] flex items-end sm:items-center justify-center
            opacity-0 pointer-events-none transition-opacity duration-250">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closePromoIhModal()"></div>
    <div id="promo-ih-card"
         class="relative w-full sm:max-w-sm bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl overflow-hidden"
         style="transform:translateY(100%);transition:transform .35s cubic-bezier(0.34,1.3,0.64,1);">

        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#E8591A]">Pilih Suhu</p>
                <h3 id="promo-ih-name" class="font-bold text-[#0D0D0D] text-lg"
                    style="font-family:'Cormorant Garamond',serif;"></h3>
            </div>
            <button onclick="closePromoIhModal()"
                    class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="px-5 py-4 space-y-3">
            <label class="block cursor-pointer">
                <input type="radio" name="promo_ih" value="hot" class="sr-only" checked onchange="updatePromoIhBtn()">
                <div id="promo-card-hot"
                     class="flex items-center justify-between p-4 rounded-2xl border-2 border-[#E8591A] bg-[#E8591A]/5">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center text-xl"></div>
                        <div>
                            <p class="font-bold text-sm">Hot</p>
                            <p class="text-[10px] text-gray-400">Minuman panas</p>
                        </div>
                    </div>
                    <p id="promo-price-hot" class="font-black text-[#E8591A] text-lg">Rp 0</p>
                </div>
            </label>
            <label class="block cursor-pointer">
                <input type="radio" name="promo_ih" value="ice" class="sr-only" onchange="updatePromoIhBtn()">
                <div id="promo-card-ice"
                     class="flex items-center justify-between p-4 rounded-2xl border-2 border-gray-200 bg-white">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-xl"></div>
                        <div>
                            <p class="font-bold text-sm">Ice</p>
                            <p class="text-[10px] text-gray-400">Minuman dingin</p>
                        </div>
                    </div>
                    <p id="promo-price-ice" class="font-black text-blue-600 text-lg">Rp 0</p>
                </div>
            </label>
        </div>

        <div class="px-5 pb-6 pt-2">
            <button id="promo-ih-btn" onclick="confirmPromoIh()"
                    class="w-full bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm
                           py-3.5 rounded-2xl transition-all active:scale-[0.98]">
                 Tambah Hot ke Pesanan
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>

// Ongkir settings
var _ongkir = {
    tier1_km: 2, tier1_price: 5000, tier1_estimasi: '10 – 15 menit',
    tier2_km: 5, tier2_price: 10000, tier2_estimasi: '20 – 30 menit',
    tier3_price: 15000, tier3_estimasi: '30 – 60 menit'
};
fetch('/api/ongkir-settings')
    .then(function(r){ return r.json(); })
    .then(function(data){ _ongkir = data; })
    .catch(function(){});

// Load cart dari localStorage
var promoCart = {};
try {
    var saved = localStorage.getItem('kopi_ranting_cart');
    if (saved) promoCart = JSON.parse(saved);
} catch(e) {}
var promoWA   = '{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}';
var promoPending = null;

function fmt(n) {
    return 'Rp ' + Math.round(n||0).toLocaleString('id-ID');
}

// ── Add to cart dari promo ──
function promoAddToCart(id, name, priceHot, priceIce, emoji, stock, hasIceHot) {
    if (hasIceHot && priceIce) {
        promoPending = { id:id, name:name, priceHot:priceHot, priceIce:priceIce, emoji:emoji, stock:stock };
        openPromoIhModal();
        return;
    }
    promoDoAdd(id, name, priceHot, emoji, stock);
}

function promoDoAdd(key, name, price, emoji, stock) {
    key = String(key);
    if (promoCart[key]) {
        if (promoCart[key].qty < (stock||99)) promoCart[key].qty++;
    } else {
        promoCart[key] = { name:name, price:price, qty:1 };
    }
    updatePromoCartUI();
    showPromoToast(name + ' ditambahkan ke keranjang!');
}

function updatePromoCartUI() {
    // Simpan ke localStorage
    try { localStorage.setItem('kopi_ranting_cart', JSON.stringify(promoCart)); } catch(e) {}
    // Sync badge global
    if (typeof GlobalCart !== 'undefined') GlobalCart.updateBadges();

    var qty   = Object.values(promoCart).reduce(function(s,i){ return s+i.qty; }, 0);
    var total = Object.values(promoCart).reduce(function(s,i){ return s+i.price*i.qty; }, 0);
    var bar   = document.getElementById('promo-cart-bar');
    var badge = document.getElementById('promo-cart-badge');
    var count = document.getElementById('promo-cart-count');
    var tot   = document.getElementById('promo-cart-total');

    if (bar)   bar.style.display   = qty > 0 ? 'block' : 'none';
    if (badge) badge.textContent   = qty > 9 ? '9+' : qty;
    if (count) count.textContent   = qty;
    if (tot)   tot.textContent     = fmt(total);
}

// ── Toast notifikasi ──
function showPromoToast(msg) {
    var t = document.getElementById('promo-toast');
    if (!t) {
        t = document.createElement('div');
        t.id = 'promo-toast';
        t.className = 'fixed top-24 right-4 z-[300] bg-[#0D0D0D] text-white text-xs font-semibold px-4 py-3 rounded-2xl shadow-xl transition-all duration-300 flex items-center gap-2 max-w-xs';
        document.body.appendChild(t);
    }
    t.innerHTML = '<svg class="w-4 h-4 inline text-green-600"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> ' + msg;
    t.style.opacity = '1';
    t.style.transform = 'translateY(0)';
    clearTimeout(t._timeout);
    t._timeout = setTimeout(function(){
        t.style.opacity = '0';
        t.style.transform = 'translateY(-10px)';
    }, 2500);
}

// ── Ice/Hot Modal ──
function openPromoIhModal() {
    if (!promoPending) return;
    document.getElementById('promo-ih-name').textContent = promoPending.name;
    document.getElementById('promo-price-hot').textContent = fmt(promoPending.priceHot);
    document.getElementById('promo-price-ice').textContent = fmt(promoPending.priceIce);
    var hotR = document.querySelector('input[name="promo_ih"][value="hot"]');
    if (hotR) hotR.checked = true;
    updatePromoIhBtn();
    var modal = document.getElementById('promo-ih-modal');
    var card  = document.getElementById('promo-ih-card');
    modal.style.opacity = '1';
    modal.style.pointerEvents = 'auto';
    card.style.transform = 'translateY(0)';
    document.body.style.overflow = 'hidden';
}

function closePromoIhModal() {
    var modal = document.getElementById('promo-ih-modal');
    var card  = document.getElementById('promo-ih-card');
    card.style.transform = 'translateY(100%)';
    modal.style.opacity = '0';
    modal.style.pointerEvents = 'none';
    document.body.style.overflow = '';
}

function updatePromoIhBtn() {
    var choice = (document.querySelector('input[name="promo_ih"]:checked')||{value:'hot'}).value;
    var isHot  = choice === 'hot';
    var ch = document.getElementById('promo-card-hot');
    var ci = document.getElementById('promo-card-ice');
    var btn = document.getElementById('promo-ih-btn');
    if (ch) { ch.style.borderColor = isHot ? '#E8591A' : '#E5E7EB'; ch.style.background = isHot ? 'rgba(232,89,26,.05)' : '#fff'; }
    if (ci) { ci.style.borderColor = !isHot ? '#3B82F6' : '#E5E7EB'; ci.style.background = !isHot ? 'rgba(59,130,246,.05)' : '#fff'; }
    if (btn) btn.textContent = (isHot ? ' Tambah Hot' : ' Tambah Ice') + ' ke Pesanan';
}

function confirmPromoIh() {
    if (!promoPending) return;
    var choice = (document.querySelector('input[name="promo_ih"]:checked')||{value:'hot'}).value;
    var price  = choice === 'ice' ? promoPending.priceIce : promoPending.priceHot;
    var label  = choice === 'ice' ? 'Ice' : 'Hot';
    var key    = promoPending.id + '_' + label.toLowerCase();
    promoDoAdd(key, promoPending.name + ' (' + label + ')', price, promoPending.emoji, promoPending.stock);
    closePromoIhModal();
}

// ── Promo WA Modal ──
function openPromoWaModal() {
    var items = Object.values(promoCart);
    if (items.length === 0) { alert('Pilih produk terlebih dahulu!'); return; }

    // Populate summary
    var sumEl = document.getElementById('pwa-summary');
    if (sumEl) {
        sumEl.innerHTML = items.map(function(item) {
            return '<div class="flex items-center justify-between text-xs gap-2">' +
                '<span class="text-[#0D0D0D] font-medium flex items-center gap-1.5 min-w-0">' +
                // icon removed +
                '<span class="truncate">' + item.name + '</span>' +
                '<span class="text-gray-400 flex-shrink-0">×' + item.qty + '</span>' +
                '</span>' +
                '<span class="font-bold text-[#E8591A] flex-shrink-0">' + fmt(item.price * item.qty) + '</span>' +
                '</div>';
        }).join('');
    }

    var sub = Object.values(promoCart).reduce(function(s,i){ return s+i.price*i.qty; }, 0);
    var subEl = document.getElementById('pwa-subtotal');
    if (subEl) subEl.textContent = fmt(sub);

    // Reset form
    var n = document.getElementById('pwa-name');
    var a = document.getElementById('pwa-address');
    var d = document.getElementById('pwa-dist');
    if (n) n.value = '';
    if (a) a.value = '';
    if (d) d.value = '';

    var delR = document.querySelector('input[name="pwa_method"][value="delivery"]');
    if (delR) delR.checked = true;
    handlePwaMethod();
    pwaRecalc();

    var modal = document.getElementById('promo-wa-modal');
    var card  = document.getElementById('promo-wa-card');
    modal.style.display = 'flex';
    requestAnimationFrame(function(){
        requestAnimationFrame(function(){
            card.style.transform = 'translateY(0)';
        });
    });
    document.body.style.overflow = 'hidden';
}

function closePromoWaModal() {
    var modal = document.getElementById('promo-wa-modal');
    var card  = document.getElementById('promo-wa-card');
    card.style.transform = 'translateY(100%)';
    setTimeout(function(){
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }, 400);
}

function handlePwaMethod() {
    var method = (document.querySelector('input[name="pwa_method"]:checked')||{value:'delivery'}).value;
    var fields = document.getElementById('pwa-delivery-fields');
    var cd     = document.getElementById('pwa-card-delivery');
    var cp     = document.getElementById('pwa-card-pickup');
    var isDel  = method === 'delivery';

    if (fields) fields.style.display = isDel ? '' : 'none';

    if (cd) {
        cd.style.borderColor = isDel ? '#E8591A' : '#E5E7EB';
        cd.style.background  = isDel ? 'rgba(232,89,26,.05)' : '#fff';
    }
    if (cp) {
        cp.style.borderColor = !isDel ? '#E8591A' : '#E5E7EB';
        cp.style.background  = !isDel ? 'rgba(232,89,26,.05)' : '#fff';
    }

    // Reset semua field saat ganti metode
    var nameEl    = document.getElementById('pwa-name');
    var phoneEl   = document.getElementById('pwa-phone');
    var patokanEl = document.getElementById('pwa-patokan');
    if (nameEl)    nameEl.value    = '';
    if (phoneEl)   phoneEl.value   = '';
    if (patokanEl) patokanEl.value = '';

    // Reset GPS & alamat
    document.getElementById('pwa-address').value = '';
    document.getElementById('pwa-dist').value    = '0';

    var autoResult = document.getElementById('pwa-auto-result');
    if (autoResult) autoResult.classList.add('hidden');

    var gpsText = document.getElementById('pwa-btn-detect-gps-text');
    if (gpsText) gpsText.textContent = 'Klik untuk Deteksi Lokasi GPS';

    var gpsBtn = document.getElementById('pwa-btn-detect-gps');
    if (gpsBtn) gpsBtn.disabled = false;

    // Sembunyikan estimasi
    var estBox = document.getElementById('pwa-estimasi-box');
    if (estBox) estBox.classList.add('hidden');

    // Show/hide patokan
    var patokanWrap = document.getElementById('pwa-patokan-wrap');
    if (patokanWrap) patokanWrap.style.display = isDel ? '' : 'none';

    pwaLocationMode = 'auto';

    pwaRecalc();
}

function isValidPhone(phone) {
    var cleaned = phone.replace(/[\s\-\.\(\)]/g, '');
    return /^(\+?62|0)8[0-9]{8,12}$/.test(cleaned);
}

function pwaRecalc() {
    var method  = (document.querySelector('input[name="pwa_method"]:checked')||{value:'delivery'}).value;
    var km      = parseFloat((document.getElementById('pwa-dist')||{}).value||0)||0;
    var subText = ((document.getElementById('pwa-subtotal')||{}).textContent||'').replace(/[^0-9]/g,'');
    var sub     = parseInt(subText)||0;
    var ong     = method==='delivery' ? (km<=0?0:km<=_ongkir.tier1_km?_ongkir.tier1_price:km<=_ongkir.tier2_km?_ongkir.tier2_price:_ongkir.tier3_price) : 0;
    var tot     = sub + ong;

    // Estimasi
    var estBox  = document.getElementById('pwa-estimasi-box');
    var estText = document.getElementById('pwa-estimasi-text');
    if (estBox && estText) {
        if (method === 'delivery' && km > 0) {
            var est = km<=_ongkir.tier1_km ? _ongkir.tier1_estimasi : km<=_ongkir.tier2_km ? _ongkir.tier2_estimasi : _ongkir.tier3_estimasi;
            estText.textContent = est;
            estBox.classList.remove('hidden');
        } else {
            estBox.classList.add('hidden');
        }
    }

    // Cost rows
    var rowsEl = document.getElementById('pwa-cost-rows');
    var gtEl   = document.getElementById('pwa-grand-total');
    if (rowsEl) {
        var html = '';
        document.querySelectorAll('#pwa-summary > div').forEach(function(row) {
            var nameEl  = row.querySelector('.font-medium');
            var priceEl = row.querySelector('.font-bold');
            if (nameEl && priceEl) {
                html += '<div class="flex justify-between text-xs gap-2"><span class="text-gray-500 truncate">' +
                    nameEl.textContent.trim() + '</span><span class="font-medium text-[#0D0D0D] flex-shrink-0">' +
                    priceEl.textContent + '</span></div>';
            }
        });
        if (method === 'delivery') {
            html += '<div class="flex justify-between text-xs gap-2"><span class="text-gray-500"><svg class="w-4 h-4 inline text-orange-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg> Ongkir (' +
                (km||'–') + ' km)</span><span class="font-medium text-[#0D0D0D] flex-shrink-0">Rp ' +
                ong.toLocaleString('id-ID') + '</span></div>';
        }
        rowsEl.innerHTML = html;
    }
    if (gtEl) gtEl.textContent = 'Rp ' + tot.toLocaleString('id-ID');

    var nameV   = ((document.getElementById('pwa-name')||{}).value||'').trim();
    var addrV   = ((document.getElementById('pwa-address')||{}).value||'').trim();
    var phoneV  = ((document.getElementById('pwa-phone')||{}).value||'').trim();
    var patokanV = ((document.getElementById('pwa-patokan')||{}).value||'').trim();
    var phoneOk = isValidPhone(phoneV);
    var valid;
    if (method === 'delivery') {
        valid = nameV.length > 0 && addrV.length > 0 && phoneOk && patokanV.length > 0;
    } else {
        valid = nameV.length > 0 && phoneOk;
    }
    var btn = document.getElementById('pwa-send-btn');
    if (btn) btn.disabled = !valid;
}

function sendPromoWhatsApp() {
    var method  = (document.querySelector('input[name="pwa_method"]:checked')||{value:'delivery'}).value;
    var name    = (document.getElementById('pwa-name').value||'').trim();
    var address = (document.getElementById('pwa-address').value||'').trim();
    var km      = parseFloat(document.getElementById('pwa-dist').value||0)||0;
    var phone   = (document.getElementById('pwa-phone')||{value:''}).value||'';

    var patokan = (document.getElementById('pwa-patokan')||{value:''}).value||'';
    if (!name) { alert('Nama pemesan belum diisi!'); document.getElementById('pwa-name').focus(); return; }
    if (!isValidPhone(phone)) { alert('Nomor HP tidak valid! Gunakan format 08xxxxxxxxxx atau +628xxxxxxxxxx.'); document.getElementById('pwa-phone').focus(); return; }
    if (method==='delivery' && !address) { alert('Alamat belum diisi! Klik tombol Deteksi Lokasi GPS.'); return; }
    if (method==='delivery' && !patokan.trim()) { alert('Patokan rumah wajib diisi!'); document.getElementById('pwa-patokan').focus(); return; }

    var ong   = method==='delivery' ? (km<=0?0:km<=_ongkir.tier1_km?_ongkir.tier1_price:km<=_ongkir.tier2_km?_ongkir.tier2_price:_ongkir.tier3_price) : 0;
    var sub   = Object.values(promoCart).reduce(function(s,i){ return s+i.price*i.qty; }, 0);
    var total = sub + ong;

    // Kumpulkan items
    var items = Object.values(promoCart).map(function(item) {
        var nameParts = item.name.split(' (');
        return {
            name:    nameParts[0],
            variant: nameParts[1] ? nameParts[1].replace(')', '') : null,
            price:   item.price,
            qty:     item.qty,
        };
    });

    // Disable tombol
    var btn = document.getElementById('pwa-send-btn');
    if (btn) { btn.disabled = true; btn.innerHTML = '<svg class="w-4 h-4 animate-spin inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Menyimpan...'; }

    // Simpan ke database
    fetch('{{ route('order.store') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({
            customer_name:    name,
            customer_phone:   phone,
            customer_address: address,
            distance_km:      km,
            delivery_method:  method,
            payment_method: 'qris',
            subtotal:         sub,
            ongkir:           ong,
            total:            total,
            items:            JSON.stringify(items),
            patokan:          (document.getElementById('pwa-patokan')||{value:''}).value||'',
            notes:            '',
        })
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
        if (data.success) {
            // Buka WA
            window.open(data.wa_url, '_blank');
            // Clear cart
            promoCart = {};
            try { localStorage.removeItem('kopi_ranting_cart'); } catch(e) {}
            updatePromoCartUI();
            // Redirect ke tracking
            setTimeout(function(){
                window.location.href = data.tracking_url;
            }, 1000);
        } else {
            var errMsg = data.error || 'Gagal menyimpan pesanan. Coba lagi.';
            alert(errMsg);
            if (btn) { btn.disabled = false; btn.textContent = 'Pesan via WhatsApp'; }
        }
    })
    .catch(function(e){
        alert('Error: ' + e.message);
        if (btn) { btn.disabled = false; btn.textContent = 'Pesan via WhatsApp'; }
    });
}

// ── Cart Modal ──
function openPromoCartModal() {
    var items = Object.values(promoCart);
    var qty   = items.reduce(function(s,i){ return s+i.qty; }, 0);
    var total = items.reduce(function(s,i){ return s+i.price*i.qty; }, 0);

    document.getElementById('modal-cart-count').textContent = qty;
    document.getElementById('modal-cart-total').textContent = fmt(total);

    var container = document.getElementById('promo-cart-items');
    if (items.length === 0) {
        container.innerHTML = '<div class="text-center py-10 text-gray-400"><p class="text-4xl mb-2"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg></p><p class="text-sm">Keranjang kosong</p></div>';
    } else {
        container.innerHTML = items.map(function(item, idx) {
            var key = Object.keys(promoCart)[idx];
            return '<div class="flex items-center justify-between gap-3 p-3 bg-[#FAF6F1] rounded-2xl border border-[#F0E9DF]">' +
                '<div class="flex items-center gap-3 min-w-0">' +
// no icon +
                '<div class="min-w-0">' +
                '<p class="text-sm font-semibold text-[#0D0D0D] truncate">' + item.name + '</p>' +
                '<p class="text-xs text-[#E8591A] font-bold">' + fmt(item.price) + '</p>' +
                '</div>' +
                '</div>' +
                '<div class="flex items-center gap-2 flex-shrink-0">' +
                '<button onclick="promoChangeQty(\'' + key + '\', -1)" class="w-7 h-7 bg-white rounded-lg border border-gray-200 flex items-center justify-center font-bold text-gray-600 hover:bg-red-50 hover:text-red-500 transition-colors">−</button>' +
                '<span class="w-6 text-center font-bold text-sm">' + item.qty + '</span>' +
                '<button onclick="promoChangeQty(\'' + key + '\', 1)" class="w-7 h-7 bg-[#E8591A] rounded-lg flex items-center justify-center font-bold text-white hover:bg-[#C44A10] transition-colors">+</button>' +
                '</div>' +
                '</div>';
        }).join('');
    }

    var modal = document.getElementById('promo-cart-modal');
    var card  = document.getElementById('promo-cart-card');
    modal.style.display = 'flex';
    requestAnimationFrame(function(){
        requestAnimationFrame(function(){
            card.style.transform = 'translateY(0)';
        });
    });
    document.body.style.overflow = 'hidden';
}

function closePromoCartModal() {
    var modal = document.getElementById('promo-cart-modal');
    var card  = document.getElementById('promo-cart-card');
    card.style.transform = 'translateY(100%)';
    setTimeout(function(){
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }, 400);
}

function promoChangeQty(key, delta) {
    if (!promoCart[key]) return;
    promoCart[key].qty += delta;
    if (promoCart[key].qty <= 0) delete promoCart[key];
    updatePromoCartUI();
    openPromoCartModal(); // refresh modal
}

function clearPromoCart() {
    promoCart = {};
    try { localStorage.removeItem('kopi_ranting_cart'); } catch(e) {}
    updatePromoCartUI();
    closePromoCartModal();
}

// ═══ LOCATION MODE PROMO ═══
var pwaLocationMode = 'auto';
var CAFE_LAT_PROMO = -6.5299736;
var CAFE_LNG_PROMO = 110.7448057;


function detectLocationPwaNew() {
    if (!navigator.geolocation) {
        alert('Browser tidak mendukung GPS. Gunakan mode manual.');
        // manual mode removed
        return;
    }

    var btn  = document.getElementById('pwa-btn-detect-gps');
    var text = document.getElementById('pwa-btn-detect-gps-text');
    btn.disabled = true;
    btn.classList.add('opacity-70');
    text.textContent = 'Mendeteksi lokasi...';

    navigator.geolocation.getCurrentPosition(
        function(position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;
            var R   = 6371;
            var dLat = (CAFE_LAT_PROMO - lat) * Math.PI / 180;
            var dLng = (CAFE_LNG_PROMO - lng) * Math.PI / 180;
            var a   = Math.sin(dLat/2)*Math.sin(dLat/2) +
                      Math.cos(lat*Math.PI/180)*Math.cos(CAFE_LAT_PROMO*Math.PI/180)*
                      Math.sin(dLng/2)*Math.sin(dLng/2);
            var km  = Math.round(R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a)) * 10) / 10;

            document.getElementById('pwa-dist').value = km;

            var result   = document.getElementById('pwa-auto-result');
            var addrDisp = document.getElementById('pwa-auto-address-display');
            var distDisp = document.getElementById('pwa-auto-distance-display');

            distDisp.textContent = 'Jarak: ' + km + ' km dari Kopi Ranting';
            addrDisp.textContent = 'Memuat nama lokasi...';
            result.classList.remove('hidden');

            btn.disabled = false;
            btn.classList.remove('opacity-70');
            text.textContent = 'Lokasi Terdeteksi — Klik untuk Refresh';

            fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng, {
                headers: { 'Accept-Language': 'id' }
            })
            .then(function(r){ return r.json(); })
            .then(function(data){
                var addr = '';
                if (data.address) {
                    var parts = [];
                    if (data.address.road) parts.push(data.address.road);
                    if (data.address.village || data.address.suburb) parts.push(data.address.village || data.address.suburb);
                    if (data.address.city || data.address.town || data.address.county) parts.push(data.address.city || data.address.town || data.address.county);
                    addr = parts.join(', ');
                }
                if (!addr) addr = data.display_name ? data.display_name.split(',').slice(0,3).join(',') : 'Lokasi terdeteksi';
                addrDisp.textContent = addr;
                document.getElementById('pwa-address').value = addr;
            })
            .catch(function(){
                var coord = 'Koordinat: ' + lat.toFixed(5) + ', ' + lng.toFixed(5);
                addrDisp.textContent = coord;
                document.getElementById('pwa-address').value = coord;
            });

            pwaRecalc();
        },
        function(error) {
            btn.disabled = false;
            btn.classList.remove('opacity-70');
            text.textContent = 'Klik untuk Deteksi Lokasi GPS';
            var msgs = {1:'Izin GPS ditolak. Pastikan izin lokasi diaktifkan.',2:'Lokasi tidak tersedia.',3:'Timeout GPS.'};
            alert(msgs[error.code] || 'Gagal deteksi lokasi.');
            // manual mode removed
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}

function resetPwaAutoLocation() {
    document.getElementById('pwa-auto-result').classList.add('hidden');
    document.getElementById('pwa-btn-detect-gps-text').textContent = 'Klik untuk Deteksi Lokasi GPS';
    document.getElementById('pwa-address').value = '';
    document.getElementById('pwa-dist').value = '0';
    document.getElementById('pwa-btn-detect-gps').disabled = false;
    document.getElementById('pwa-estimasi-box').classList.add('hidden');
    pwaRecalc();
}

</script>
@endpush

@endsection