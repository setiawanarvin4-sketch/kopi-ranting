{{-- FILE: resources/views/menu.blade.php — GANTI SELURUH ISI --}}
@extends('layouts.app')
@section('title', 'Menu')
@section('meta_desc', 'Jelajahi menu lengkap Kopi Ranting.')

@section('content')

{{-- ═══ HERO ═══ --}}
<section class="relative bg-[#0D0D0D] overflow-hidden" style="height:220px;">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1920&q=80"
             alt="Menu" class="w-full h-full object-cover opacity-20">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-[#0D0D0D]/60 to-[#0D0D0D]"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex flex-col justify-end pb-8">
        <nav class="flex items-center gap-2 text-xs text-white/30 mb-2">
            <a href="{{ route('home') }}" class="hover:text-[#E8591A]">Home</a>
            <span>/</span>
            <span class="text-white/60">Menu</span>
        </nav>
        <div class="flex items-end justify-between gap-4">
            <h1 class="font-bold text-white text-4xl sm:text-5xl leading-none"
                style="font-family:'Cormorant Garamond',serif;">
                Menu <span style="color:#E8591A;">Kami</span>
            </h1>
            <div class="flex items-center gap-4 text-right">
                <div>
                    <p class="font-bold text-2xl text-white" style="font-family:'Cormorant Garamond',serif;">
                        {{ $totalProducts }}
                    </p>
                    <p class="text-white/30 text-[10px] uppercase tracking-wider">Menu</p>
                </div>
                <div class="w-px h-8 bg-white/10"></div>
                <div>
                    <p class="font-bold text-2xl text-white" style="font-family:'Cormorant Garamond',serif;">
                        {{ $totalCategories }}
                    </p>
                    <p class="text-white/30 text-[10px] uppercase tracking-wider">Kategori</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ═══ MAIN ═══ --}}
<section class="bg-[#FAF6F1] min-h-screen pb-28">
    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8">
        <div class="flex gap-0 lg:gap-6">

            {{-- ─── SIDEBAR DESKTOP ─── --}}
            <aside class="hidden lg:block w-56 xl:w-60 flex-shrink-0">
                <div class="sticky top-20 pt-8 pb-6 pr-2 max-h-[calc(100vh-5rem)] overflow-y-auto">

                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400 mb-4 flex items-center gap-2">
                        <span class="w-4 h-px bg-[#E8591A]"></span> Kategori
                    </p>

                    {{-- Semua --}}
                    <button data-filter="all"
                            class="filter-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl mb-1
                                   text-left text-sm font-semibold active-filter transition-all duration-200"
                            aria-pressed="true">
                        <div class="flex items-center gap-2.5">
    <span class="w-7 h-7 rounded-lg bg-[#E8591A]/10 flex items-center justify-center flex-shrink-0">
        <svg class="w-4 h-4 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
        </svg>
    </span>
    <span>Semua Menu</span>
</div>
                        <span class="count-badge text-[10px] font-bold bg-[#E8591A] text-white
                                     px-2 py-0.5 rounded-full ml-1 flex-shrink-0">
                            {{ $totalProducts }}
                        </span>
                    </button>

                    @php
                    $catIcons = [
                        'espresso'=>'🫘','kopsu'=>'','signature'=>'⭐','matcha'=>'',
                        'choco'=>'','tea'=>'🫖','food'=>'','snack'=>'',
                    ];
                    @endphp

                    @foreach($categories as $cat)
                    <button data-filter="{{ $cat->id }}" data-name="{{ $cat->name }}"
                            class="filter-btn w-full flex items-center justify-between px-3 py-2.5 rounded-xl mb-0.5
                                   text-left text-sm font-medium text-gray-500
                                   hover:bg-white hover:text-[#0D0D0D] hover:shadow-sm transition-all duration-200"
                            aria-pressed="false">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-7 h-7 rounded-lg bg-white flex items-center justify-center shadow-sm flex-shrink-0">
                                <svg class="w-4 h-4 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                                </svg>
                            </span>
                            <span class="truncate">{{ $cat->name }}</span>
                        </div>
                        <span class="text-[10px] font-semibold text-gray-400 bg-gray-100
                                     px-2 py-0.5 rounded-full ml-1 flex-shrink-0">
                            {{ $cat->products_count }}
                        </span>
                    </button>
                    @endforeach

                    {{-- Info box --}}
                    <div class="mt-5 pt-4 border-t border-[#F0E9DF] space-y-3">
                        <a href="https://wa.me/6287876814992" target="_blank"
                           class="flex items-center gap-2 w-full px-3 py-2.5 rounded-xl
                                  bg-green-50 border border-green-100 text-green-700 text-xs font-medium
                                  hover:bg-green-100 transition-all">
                            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.132.558 4.13 1.533 5.863L0 24l6.318-1.508A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.011-1.378l-.36-.213-3.75.895.952-3.665-.234-.376A9.796 9.796 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182c5.421 0 9.818 4.396 9.818 9.818 0 5.421-4.397 9.818-9.818 9.818z"/>
                            </svg>
                            WhatsApp Kami
                        </a>
                        <div class="bg-white rounded-xl p-3 border border-[#F0E9DF]">
                            <p class="text-[9px] font-bold uppercase tracking-wider text-gray-400 mb-2">Ongkir</p>
                            @php
                            $o1km = \App\Models\Setting::get('ongkir_1_km_max', 2);
                            $o1p  = \App\Models\Setting::get('ongkir_1_price', 5000);
                            $o2km = \App\Models\Setting::get('ongkir_2_km_max', 5);
                            $o2p  = \App\Models\Setting::get('ongkir_2_price', 10000);
                            $o3p  = \App\Models\Setting::get('ongkir_3_price', 15000);
                            $ongkirList = [
                                ["0–{$o1km} km", 'Rp '.number_format($o1p,0,',','.'), 'bg-green-400'],
                                ["{$o1km}–{$o2km} km", 'Rp '.number_format($o2p,0,',','.'), 'bg-amber-400'],
                                [">{$o2km} km", 'Rp '.number_format($o3p,0,',','.'), 'bg-red-400'],
                            ];
                            @endphp
                            @foreach($ongkirList as $o)
                            <div class="flex justify-between items-center text-[10px] mb-1.5 last:mb-0">
                                <span class="flex items-center gap-1.5 text-gray-500">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $o[2] }} flex-shrink-0"></span>
                                    {{ $o[0] }}
                                </span>
                                <span class="font-semibold text-[#0D0D0D]">{{ $o[1] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </aside>

            {{-- ─── MAIN PRODUCTS ─── --}}
            <main class="flex-1 min-w-0 py-5 sm:py-8">

                {{-- Toolbar --}}
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 id="active-label"
                            class="font-bold text-xl sm:text-2xl text-[#0D0D0D]"
                            style="font-family:'Cormorant Garamond',serif;">
                            Semua Menu
                        </h2>
                        <p id="result-count" class="text-gray-500 text-xs sm:text-sm mt-0.5">
                            {{ $totalProducts }} produk tersedia
                        </p>
                    </div>
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                        </svg>
                        <input type="text" id="search-input" placeholder="Cari menu..."
                               class="pl-9 pr-3 py-2.5 bg-white border border-[#F0E9DF] rounded-xl text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A]
                                      w-full sm:w-44 placeholder-gray-400 transition-all">
                    </div>
                </div>

                {{-- Mobile Pills --}}
                <div class="lg:hidden mb-4 -mx-3 px-3">
                    <div class="flex gap-2 overflow-x-auto pb-1.5"
                        style="scrollbar-width:none;-webkit-overflow-scrolling:touch;">

                        <button data-filter="all"
                                class="filter-btn-mobile flex-shrink-0 px-4 py-2 rounded-full text-xs font-semibold
                                    whitespace-nowrap active-filter-mobile transition-all duration-200
                                    flex items-center gap-1.5">

                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                            </svg>

                            Semua
                        </button>

                        @foreach($categories as $cat)
                        <button data-filter="{{ $cat->id }}"
                                class="filter-btn-mobile flex-shrink-0 px-4 py-2 rounded-full text-xs font-medium
                                    whitespace-nowrap bg-white text-gray-500 border border-[#F0E9DF]
                                    transition-all duration-200 flex items-center gap-1.5">

                            <svg class="w-3.5 h-3.5 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                            </svg>

                            {{ $cat->name }}
                        </button>
                        @endforeach

                    </div>
                </div>
                {{-- ─── GRID ─── --}}
                <div id="products-grid"
                     class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4">

                    @forelse($products as $product)
                    <div class="product-card showing"
                         data-category="{{ $product->category_id }}"
                         data-name="{{ strtolower($product->name) }}"
                         data-category-name="{{ strtolower($product->category->name ?? '') }}">

                        <article data-product-id="{{ $product->id }}"
                                 class="group bg-white rounded-2xl sm:rounded-3xl overflow-hidden
                                        border border-[#F0E9DF] h-full flex flex-col
                                        hover:shadow-xl hover:-translate-y-1 transition-all duration-300">

                            {{-- Image --}}
                            <div class="relative overflow-hidden bg-[#FAF6F1]" style="aspect-ratio:4/3;">
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                     loading="lazy"
                                     class="w-full h-full object-cover group-hover:scale-110
                                            transition-transform duration-600">

                                {{-- Overlay --}}
                                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent
                                            opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                                {{-- Top badges --}}
                                <div class="absolute top-2 left-2 flex flex-col gap-1">
                                    @if($product->is_featured)
                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold bg-amber-400 text-amber-900 px-2 py-0.5 rounded-full">
                                        <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                        </svg>
                                        Favorit
                                    </span>
                                    @endif
                                    @if($product->has_ice_hot)
                                    <span class="inline-flex items-center gap-1 text-[9px] font-bold bg-blue-500 text-white px-2 py-0.5 rounded-full">
                                        <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 3v18M7 8l5-5 5 5M7 16l5 5 5-5"/>
                                        </svg>
                                        Ice/Hot
                                    </span>
                                    @endif
                                    @if($product->stock == 0)
                                    <span class="text-[9px] font-bold bg-red-500 text-white px-2 py-0.5 rounded-full">Habis</span>
                                    @elseif($product->stock <= 5)
                                    <span class="text-[9px] font-bold bg-orange-500 text-white px-2 py-0.5 rounded-full">
                                        Sisa {{ $product->stock }}
                                    </span>
                                    @endif
                                </div>

                                {{-- Category --}}
                                <div class="absolute top-2 right-2">
                                    <span class="text-[9px] font-medium bg-black/30 backdrop-blur-sm
                                                 text-white/90 px-2 py-0.5 rounded-full border border-white/10">
                                        {{ $product->category->name ?? '—' }}
                                    </span>
                                </div>

                                {{-- Hover quick add (desktop only) --}}
                                @if($product->stock > 0)
                                <div class="absolute inset-x-2 bottom-2 hidden sm:block
                                            translate-y-2 opacity-0
                                            group-hover:translate-y-0 group-hover:opacity-100
                                            transition-all duration-300">
                                    <button onclick="handleAddToCart(
                                                '{{ $product->id }}',
                                                '{{ addslashes($product->name) }}',
                                                {{ $product->price }},
                                                {{ $product->price_ice ?? 'null' }},
                                                '{{ $product->category->slug ?? "kopi" }}',
                                                {{ $product->stock }},
                                                {{ $product->has_ice_hot ? 'true' : 'false' }},
                                                '{{ addslashes($product->variant_note ?? '') }}'
                                            )"
                                            data-add-btn
                                            class="w-full flex items-center justify-center gap-1.5
                                                   bg-[#E8591A] text-white text-xs font-bold
                                                   py-2 rounded-xl hover:bg-[#C44A10] transition-colors
                                                   shadow-lg shadow-[#E8591A]/40">
                                        + Tambah
                                    </button>
                                </div>

                                {{-- Qty stepper (shown when in cart) --}}
                                <div data-qty-wrap
                                     class="hidden absolute inset-x-2 bottom-2">
                                    <div class="flex items-center gap-1.5 bg-white/95 backdrop-blur-sm rounded-xl p-1 shadow-lg">
                                        <button onclick="KR.changeQty('{{ $product->id }}', -1)"
                                                class="w-7 h-7 rounded-lg bg-gray-100 hover:bg-red-50 hover:text-red-500
                                                       font-bold text-base flex items-center justify-center flex-shrink-0
                                                       transition-all">−</button>
                                        <span data-qty-num
                                              class="flex-1 text-center font-bold text-[#0D0D0D] text-xs">1</span>
                                        <button onclick="handleAddToCart(
                                                    '{{ $product->id }}',
                                                    '{{ addslashes($product->name) }}',
                                                    {{ $product->price }},
                                                    {{ $product->price_ice ?? 'null' }},
                                                    '{{ $catIcons[strtolower($product->category->slug ?? '')] ?? '' }}',
                                                    {{ $product->stock }},
                                                    {{ $product->has_ice_hot ? 'true' : 'false' }},
                                                    '{{ addslashes($product->variant_note ?? '') }}'
                                                )"
                                                class="w-7 h-7 rounded-lg bg-[#E8591A] hover:bg-[#C44A10]
                                                       text-white font-bold text-base flex items-center justify-center
                                                       flex-shrink-0 transition-all">+</button>
                                    </div>
                                </div>
                                @endif
                            </div>

                            {{-- Card body --}}
                            <div class="p-3 sm:p-4 flex flex-col flex-1">
                                <span class="text-[9px] font-bold text-[#E8591A] uppercase tracking-wider">
                                    {{ $product->category->name ?? '' }}
                                </span>
                                <h3 class="font-bold text-[#0D0D0D] text-sm sm:text-base leading-snug mt-0.5 mb-2
                                           group-hover:text-[#E8591A] transition-colors line-clamp-2"
                                    style="font-family:'Cormorant Garamond',serif;">
                                    {{ $product->name }}
                                </h3>

                                <div class="flex-1"></div>

                                {{-- Harga --}}
                                <div class="mb-3 mt-2">
                                    @if($product->has_ice_hot)
                                    {{-- Ice & Hot --}}
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] text-red-500 font-medium flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M13.5 2s.5 2-1 4c-1.2 1.6-3.5 2.8-3.5 6a5 5 0 0010 0c0-2.5-1.2-4.1-2.8-5.8C14.8 4.8 13.5 2 13.5 2z"/>
                                                </svg>
                                                Hot
                                            </span>
                                            <span class="font-bold text-[#0D0D0D] text-sm">
                                                {{ $product->formatted_price }}
                                            </span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-[10px] text-blue-500 font-medium flex items-center gap-1">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 2L5 6v12l7 4 7-4V6l-7-4z"/>
                                                </svg>
                                                Ice
                                            </span>
                                            <span class="font-bold text-blue-600 text-sm">
                                                {{ $product->formatted_price_ice }}
                                            </span>
                                        </div>
                                    </div>
                                    @else
                                    {{-- Single price --}}
                                    <div class="flex items-center justify-between">
                                        <p class="font-bold text-[#0D0D0D] text-sm sm:text-lg leading-none">
                                            {{ $product->formatted_price }}
                                        </p>
                                        <span class="flex items-center gap-1 text-[9px] sm:text-xs font-medium
                                                     {{ $product->stock > 10 ? 'text-green-600' : ($product->stock > 0 ? 'text-amber-600' : 'text-red-500') }}">
                                            <span class="w-1.5 h-1.5 rounded-full flex-shrink-0
                                                         {{ $product->stock > 10 ? 'bg-green-400' : ($product->stock > 0 ? 'bg-amber-400' : 'bg-red-400') }}"></span>
                                            @if($product->stock > 10) Ada
                                            @elseif($product->stock > 0) Sisa {{ $product->stock }}
                                            @else Habis
                                            @endif
                                        </span>
                                    </div>
                                    @endif
                                </div>

                                {{-- CTA --}}
                                @if($product->stock > 0)
                                <button onclick="handleAddToCart(
                                            '{{ $product->id }}',
                                            '{{ addslashes($product->name) }}',
                                            {{ $product->price }},
                                            {{ $product->price_ice ?? 'null' }},
                                            '{{ $catIcons[strtolower($product->category->slug ?? '')] ?? '' }}',
                                            {{ $product->stock }},
                                            {{ $product->has_ice_hot ? 'true' : 'false' }},
                                            '{{ addslashes($product->variant_note ?? '') }}'
                                        )"
                                        data-add-btn
                                        class="flex items-center justify-center gap-1.5 w-full
                                               bg-[#0D0D0D] hover:bg-[#E8591A] text-white
                                               text-xs sm:text-sm font-semibold
                                               py-2.5 rounded-xl sm:rounded-2xl
                                               active:scale-95 transition-all duration-200">
                                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    @if($product->has_ice_hot) Pilih Varian @else Pesan @endif
                                </button>
                                @else
                                <button disabled
                                        class="flex items-center justify-center gap-1.5 w-full
                                               bg-gray-100 text-gray-400 text-xs sm:text-sm font-semibold
                                               py-2.5 rounded-xl sm:rounded-2xl cursor-not-allowed">
                                    Stok Habis
                                </button>
                                @endif
                            </div>
                        </article>
                    </div>
                    @empty
                    <div class="col-span-2 sm:col-span-3 py-20 text-center text-gray-400">
                    <div class="flex justify-center mb-4">
                        <svg class="w-12 h-12 text-[#E8591A]"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M8 8h8a3 3 0 010 6h-1v1a4 4 0 01-8 0V8zm8 1h1a2 2 0 010 4h-1"/>
                        </svg>
                    </div>

                        <p class="font-medium">Belum ada menu tersedia.</p>
                    </div>
                    @endforelse
                </div>

                {{-- Empty state --}}
<div id="no-results"
     class="hidden py-20 flex-col items-center justify-center text-center">

    <div class="w-16 h-16 bg-[#F0E9DF] rounded-full flex items-center justify-center mb-4 mx-auto">
        <svg class="w-8 h-8 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
        </svg>
    </div>

    <p class="font-bold text-xl text-[#0D0D0D] mb-2"
       style="font-family:'Cormorant Garamond',serif;">
        Tidak Ditemukan
    </p>

    <p class="text-gray-500 text-sm mb-5">
        Coba kata kunci lain.
    </p>

    <button onclick="resetFilter()"
            class="inline-flex items-center gap-2 text-sm font-semibold text-[#E8591A] hover:underline">

        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M15 19l-7-7 7-7"/>
        </svg>

        Tampilkan semua
    </button>
</div>
            </main>
        </div>
    </div>
</section>

{{-- ═══ STICKY CART BAR ═══ --}}
<div id="sticky-cart-bar" style="display:none;"
     class="fixed bottom-0 left-0 right-0 z-50
            bg-white border-t border-[#F0E9DF] shadow-2xl">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between py-3 gap-3">
            <div class="flex items-center gap-2.5 cursor-pointer" onclick="openMenuCartModal()">
                <div class="relative flex-shrink-0">
                    <div class="w-9 h-9 bg-[#E8591A]/10 rounded-xl flex items-center justify-center">
                        <svg class="w-4 h-4 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </div>
                    <span id="cart-badge"
                          class="absolute -top-1 -right-1 w-4 h-4 bg-[#E8591A] text-white text-[9px]
                                 font-black rounded-full flex items-center justify-center border border-white">0</span>
                </div>
                <div>
                    <p class="font-bold text-xs sm:text-sm text-[#0D0D0D] leading-tight">
                        <span id="cart-count-text">0</span> item dipilih
                    </p>
                    <p class="text-[10px] sm:text-xs text-gray-400">
                        Total: <span id="cart-total-text" class="font-bold text-[#E8591A]">Rp 0</span>
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button onclick="KR.clearCart()"
                        class="text-[10px] text-gray-400 hover:text-red-500 transition-colors hidden sm:block">
                    Hapus Semua
                </button>
                <button onclick="KR.openWaModal()"
                        class="flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10]
                               text-white font-bold text-xs sm:text-sm
                               px-4 sm:px-5 py-2.5 rounded-xl sm:rounded-2xl
                               active:scale-95 transition-all shadow-lg shadow-[#E8591A]/30">
                    <svg class="w-3.5 h-3.5 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                    </svg>
                    <span class="hidden sm:inline">Pesan via </span>WhatsApp
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ═══ MENU CART DETAIL MODAL ═══ --}}
<div id="menu-cart-modal"
     style="display:none;"
     class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeMenuCartModal()"></div>
    <div id="menu-cart-card"
         class="relative w-full sm:max-w-md bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl max-h-[85vh] overflow-y-auto"
         style="transform:translateY(100%);transition:transform .4s cubic-bezier(0.34,1.3,0.64,1);">

        <div class="sm:hidden flex justify-center pt-3 pb-1">
            <div class="w-10 h-1 bg-gray-200 rounded-full"></div>
        </div>

        {{-- Header --}}
        <div class="sticky top-0 bg-white px-5 py-4 border-b border-gray-100 flex items-center justify-between z-10">
            <div>
                <p class="font-bold text-[#0D0D0D]">Keranjang Kamu</p>
                <p class="text-xs text-gray-400 mt-0.5"><span id="menu-modal-count">0</span> item dipilih</p>
            </div>
            <button onclick="closeMenuCartModal()"
                    class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200 transition-colors">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Items --}}
        <div id="menu-cart-items" class="px-5 py-4 space-y-3"></div>

        {{-- Footer --}}
        <div class="sticky bottom-0 bg-white border-t border-gray-100 px-5 py-4">
            <div class="flex justify-between items-center mb-4">
                <span class="font-bold text-[#0D0D0D]">Total Bayar</span>
                <span id="menu-modal-total" class="font-black text-[#E8591A] text-xl">Rp 0</span>
            </div>
            <button onclick="closeMenuCartModal(); KR.openWaModal();"
                    class="w-full flex items-center justify-center gap-2 text-sm font-bold
                           bg-[#E8591A] hover:bg-[#C44A10] text-white py-3.5 rounded-2xl
                           transition-colors shadow-lg shadow-[#E8591A]/30">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                </svg>
                Pesan via WhatsApp
            </button>
            <button onclick="KR.clearCart(); closeMenuCartModal();"
                    class="w-full mt-2 text-xs text-gray-400 hover:text-red-500 transition-colors py-1">
                Hapus Semua Item
            </button>
        </div>
    </div>
</div>

{{-- ═══ ICE/HOT PICKER MODAL ═══ --}}
<div id="ih-modal"
     class="fixed inset-0 z-[110] flex items-end sm:items-center justify-center
            opacity-0 pointer-events-none transition-opacity duration-250">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeIhModal()"></div>
    <div id="ih-card"
         class="relative w-full sm:max-w-sm bg-white rounded-t-3xl sm:rounded-3xl shadow-2xl
                max-h-[80vh] overflow-hidden flex flex-col"
         style="transform:translateY(100%);transition:transform .35s cubic-bezier(0.34,1.3,0.64,1);">

        <div class="sm:hidden flex justify-center pt-3 pb-1 flex-shrink-0">
            <div class="w-10 h-1 bg-gray-200 rounded-full"></div>
        </div>

        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between flex-shrink-0">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider text-[#E8591A]">Pilih Suhu</p>
                <h3 id="ih-name" class="font-bold text-[#0D0D0D] text-lg leading-tight"
                    style="font-family:'Cormorant Garamond',serif;"></h3>
            </div>
            <button onclick="closeIhModal()"
                    class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="px-5 py-5 space-y-3 flex-1">
            {{-- Hot --}}
            <label class="block cursor-pointer">
                <input type="radio" name="ih_choice" value="hot" class="sr-only" checked onchange="updateIhConfirm()">
                <div id="ih-card-hot"
                     class="flex items-center justify-between p-4 rounded-2xl border-2
                            border-[#E8591A] bg-[#E8591A]/5 transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center text-xl flex-shrink-0"></div>
                        <div>
                            <p class="font-bold text-sm text-[#0D0D0D]">Hot</p>
                            <p class="text-[10px] text-gray-400">Minuman panas</p>
                        </div>
                    </div>
                    <p id="ih-price-hot" class="font-black text-[#E8591A] text-lg">Rp 0</p>
                </div>
            </label>

            {{-- Ice --}}
            <label class="block cursor-pointer">
                <input type="radio" name="ih_choice" value="ice" class="sr-only" onchange="updateIhConfirm()">
                <div id="ih-card-ice"
                     class="flex items-center justify-between p-4 rounded-2xl border-2
                            border-gray-200 bg-white hover:border-blue-300 transition-all duration-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-xl flex-shrink-0"></div>
                        <div>
                            <p class="font-bold text-sm text-[#0D0D0D]">Ice</p>
                            <p class="text-[10px] text-gray-400">Minuman dingin</p>
                        </div>
                    </div>
                    <p id="ih-price-ice" class="font-black text-blue-600 text-lg">Rp 0</p>
                </div>
            </label>

            <div id="ih-note" class="hidden bg-amber-50 border border-amber-100 rounded-xl px-4 py-2.5">
                <p class="text-xs text-amber-700" id="ih-note-text"></p>
            </div>
        </div>

        <div class="px-5 pb-6 pt-3 border-t border-gray-100 flex-shrink-0">
    <button id="ih-confirm-btn" onclick="confirmIh()"
            class="w-full flex items-center justify-center gap-2
                   bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm
                   py-3.5 rounded-2xl transition-all active:scale-[0.98]">

        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 3c2 3 4 5 4 8a4 4 0 11-8 0c0-3 2-5 4-8zm0 18a6 6 0 006-6"/>
        </svg>

        Tambah Hot ke Pesanan
    </button>
</div>
    </div>
</div>

{{-- ═══ WA MODAL ═══ --}}
<div id="wa-modal"
     style="display:none;"
     class="fixed inset-0 z-[100] flex items-end sm:items-center justify-center">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="KR.closeWaModal()"></div>
    <div id="wa-card"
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
                        <p class="font-bold text-[#0D0D0D] text-sm sm:text-base">Detail Pesanan</p>
                        <p class="text-[10px] text-gray-400">Lengkapi data pengiriman</p>
                    </div>
                </div>
                <button onclick="KR.closeWaModal()"
                        class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 transition-colors">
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
                    <div id="wa-summary" class="space-y-2"></div>
                    <div class="mt-3 pt-3 border-t border-[#F0E9DF] flex justify-between">
                        <span class="text-sm font-semibold text-[#0D0D0D]">Subtotal</span>
                        <span id="wa-subtotal" class="font-black text-[#E8591A] text-base">Rp 0</span>
                    </div>
                </div>

                {{-- Metode --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Metode</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="wa_method" value="delivery" class="sr-only"
                                   checked onchange="handleWaMethod()">
                            <div id="wa-card-delivery"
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
                            <input type="radio" name="wa_method" value="pickup" class="sr-only"
                                   onchange="handleWaMethod()">
                            <div id="wa-card-pickup"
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
                    <input type="text" id="wa-name" placeholder="Nama pemesan"
                           oninput="waRecalc()"
                           class="w-full border-2 border-gray-100 rounded-xl px-4 py-2.5 text-sm bg-gray-50
                                  focus:bg-white focus:outline-none focus:border-[#E8591A] transition-colors">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                        No. HP <span class="text-red-400">*</span>
                    </label>
                    <input type="tel" id="wa-phone" placeholder="08xxxxxxxxxx"
                           inputmode="numeric"
                           oninput="this.value=this.value.replace(/[^0-9+]/g,''); waRecalc();"
                           class="w-full border-2 border-gray-100 rounded-xl px-4 py-2.5 text-sm bg-gray-50
                                focus:bg-white focus:outline-none focus:border-[#E8591A] transition-colors">
                </div>

                {{-- Alamat + Jarak --}}
                <div id="wa-delivery-fields">



                    {{-- MODE OTOMATIS --}}
                    <div id="mode-auto-section">
                        <button type="button" id="btn-detect-gps"
                                onclick="detectLocationAuto()"
                                class="w-full flex items-center justify-center gap-2 py-3.5 px-4
                                       bg-blue-50 hover:bg-blue-100 border-2 border-blue-200
                                       text-blue-700 font-semibold text-sm rounded-xl transition-all">
                            <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span id="btn-detect-gps-text">Klik untuk Deteksi Lokasi GPS</span>
                        </button>

                        {{-- Hasil deteksi --}}
                        <div id="auto-result" class="hidden mt-3 bg-green-50 border border-green-200 rounded-xl p-4">
                            <div class="flex items-start justify-between gap-2">
                                <div class="flex items-start gap-2 flex-1 min-w-0">
                                    <svg class="w-4 h-4 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-xs font-bold text-green-800">Lokasi Terdeteksi</p>
                                        <p id="auto-address-display" class="text-[10px] text-green-600 mt-0.5 leading-relaxed"></p>
                                        <p id="auto-distance-display" class="text-xs font-bold text-green-800 mt-1"></p>
                                    </div>
                                </div>
                                <button onclick="resetAutoLocation()"
                                        class="text-[10px] text-gray-400 hover:text-red-500 transition-colors flex-shrink-0 mt-0.5">
                                    Ulang
                                </button>
                            </div>
                        </div>

                        {{-- Input hidden untuk menyimpan nilai --}}

                    </div>


                    <input type="hidden" id="wa-address" value="">
                    <input type="hidden" id="wa-dist" value="0">

                    {{-- Patokan Rumah --}}
                    <div id="patokan-wrap" class="mt-3">
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                            Patokan Rumah <span class="text-red-400">*</span>
                        </label>
                        <input type="text" id="wa-patokan"
                               oninput="waRecalc()"
                               placeholder="Contoh: Depan Masjid, sebelah warung Pak Budi..."
                               class="w-full border-2 border-gray-100 rounded-xl px-4 py-2.5 text-sm bg-gray-50
                                      focus:bg-white focus:outline-none focus:border-[#E8591A] transition-colors">

                    </div>
                    
                    {{-- Estimasi waktu --}}
                    <div id="estimasi-box" class="hidden mt-3 flex items-center gap-2 bg-blue-50 border border-blue-100 rounded-xl px-3 py-2.5">
                        <svg class="w-4 h-4 text-blue-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <div>
                            <p class="text-[10px] text-blue-500 font-medium uppercase tracking-wide">Estimasi Tiba</p>
                            <p id="estimasi-text" class="text-xs font-bold text-blue-800">-</p>
                        </div>
                    </div>

                </div>

                {{-- Metode Pembayaran — Wajib QRIS --}}
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4">
                    <div class="flex items-start gap-3 mb-3">
                        
                        <div>
                            <p class="font-bold text-sm text-blue-800">Pembayaran via QRIS</p>
                            <p class="text-[10px] text-blue-600 mt-0.5">
                                Semua pesanan wajib dibayar via QRIS terlebih dahulu sebelum diproses.
                            </p>
                        </div>
                    </div>
                    <div class="flex justify-center mb-3">
                        @php $qrisImg = \App\Models\Setting::get('qris_image'); @endphp

@if($qrisImg && file_exists(public_path('images/' . $qrisImg)))
<img src="{{ asset('images/' . $qrisImg) }}" alt="QRIS Kopi Ranting"
     class="w-44 h-44 object-contain rounded-2xl border-2 border-blue-200 bg-white p-1">
@else
<div class="w-44 h-44 rounded-2xl border-2 border-dashed border-blue-200 bg-white flex items-center justify-center">
    <p class="text-xs text-blue-300 text-center px-4">
        Upload QRIS di Admin Settings
    </p>
</div>
@endif
                    </div>
                    <div class="bg-white rounded-xl p-3 border border-blue-100 space-y-1.5 text-xs text-blue-700">
                        <p>1. Scan QR Code di atas</p>
                        <p>2. Masukkan nominal sesuai total</p>
                        <p>3. Screenshot bukti pembayaran</p>
                        <p>4. Kirim pesanan via WhatsApp + bukti bayar</p>
                    </div>
                </div>
                    

                {{-- Biaya --}}
                <div class="bg-gradient-to-br from-gray-50 to-[#FAF6F1] rounded-2xl p-4 border border-[#F0E9DF]">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400 mb-3">Rincian Biaya</p>
                    <div id="wa-cost-rows" class="space-y-2 text-sm"></div>
                    <div class="h-px bg-[#F0E9DF] my-3"></div>
                    <div class="flex items-baseline justify-between">
                        <span class="font-bold text-[#0D0D0D] text-sm">Total Bayar</span>
                        <span id="wa-grand-total" class="font-black text-[#E8591A] text-xl sm:text-2xl">Rp 0</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Footer --}}
        <div class="sticky bottom-0 bg-white border-t border-gray-100 px-5 py-4 flex-shrink-0">
            <button id="wa-send-btn" onclick="KR.sendWhatsApp()"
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

{{-- ═══ MOBILE FAB ═══ --}}
<div id="cart-fab" style="display:none;"
     class="fixed right-4 z-50 lg:hidden"
     style="bottom: 80px;">
    <button onclick="KR.openWaModal()"
            class="relative w-13 h-13 bg-[#E8591A] rounded-full shadow-xl shadow-[#E8591A]/40
                   flex items-center justify-center text-white active:scale-95 transition-all"
            style="width:52px;height:52px;">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <span id="fab-count"
              class="absolute -top-1 -right-1 w-5 h-5 bg-white text-[#E8591A] text-[9px]
                     font-black rounded-full flex items-center justify-center border-2 border-[#E8591A]">0</span>
    </button>
</div>

{{-- ═══ STYLES ═══ --}}
<style>
/* Filter sidebar active */
.filter-btn.active-filter {
    background:#fff; color:#E8591A; font-weight:700;
    box-shadow: 0 2px 12px rgba(232,89,26,.12);
}
.filter-btn.active-filter .count-badge { background:#E8591A!important; color:#fff!important; }
.filter-btn:not(.active-filter) .count-badge { background:#F0E9DF; color:#6B6B6B; }

/* Mobile pills */
.filter-btn-mobile.active-filter-mobile {
    background:#E8591A!important; color:#fff!important;
    border-color:#E8591A!important;
    box-shadow:0 4px 12px rgba(232,89,26,.3);
}

/* Product in cart ring */
article.in-cart { outline:2.5px solid #E8591A; outline-offset:2px; }

/* Product card filter anim */
.product-card { transition: opacity .2s ease, transform .25s ease; }
.product-card.hiding  { opacity:0; transform:scale(.96); }
.product-card.showing { opacity:1; transform:scale(1); }
.product-card.hidden-card { display:none; }

/* Line clamp */
.line-clamp-2 { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }

/* Hide scrollbar pills */
.overflow-x-auto { scrollbar-width:none; }
.overflow-x-auto::-webkit-scrollbar { display:none; }

/* FAB position */
#cart-fab { bottom: 72px; }
@media(min-width:1024px) { #cart-fab { display:none!important; } }
</style>

@push('scripts')
<script>
    
// ═══════════════════════════════════════════════════════
// CART ENGINE
// ═══════════════════════════════════════════════════════
    // Ongkir settings dari server
var _ongkir = { tier1_km:2, tier1_price:5000, tier2_km:5, tier2_price:10000, tier3_price:15000 };

// Load dari API saat halaman buka
fetch('/api/ongkir-settings')
    .then(function(r){ return r.json(); })
    .then(function(data){
        _ongkir = data;
        // Update hints
        var fmtRb = function(n){ return 'Rp '+(n>=1000?(n/1000)+'rb':n); };
        var h1 = document.getElementById('ongkir-hint-1');
        var h2 = document.getElementById('ongkir-hint-2');
        var h3 = document.getElementById('ongkir-hint-3');
        if(h1) h1.textContent = '0–'+data.tier1_km+'km → '+fmtRb(data.tier1_price)+' · ⏱ '+data.tier1_estimasi;
        if(h2) h2.textContent = data.tier1_km+'–'+data.tier2_km+'km → '+fmtRb(data.tier2_price)+' · ⏱ '+data.tier2_estimasi;
        if(h3) h3.textContent = '>'+data.tier2_km+'km → '+fmtRb(data.tier3_price)+' · ⏱ '+data.tier3_estimasi;
    })
    .catch(function(){});

var KR = (function() {
    // Load cart dari localStorage
    var cart = {};
    try {
        var _saved = localStorage.getItem('kopi_ranting_cart');
        if (_saved) cart = JSON.parse(_saved);
    } catch(e) {}
    var WA        = '6287876814992';
    var _pending  = null; // untuk ice/hot picker

    function fmt(n) {
        return 'Rp ' + Math.round(n||0).toLocaleString('id-ID');
    }

    function getOngkir(km) {
        if (!km || km <= 0) return 0;
        if (km <= _ongkir.tier1_km) return _ongkir.tier1_price;
        if (km <= _ongkir.tier2_km) return _ongkir.tier2_price;
        return _ongkir.tier3_price;
    }
    function subtotal() {
        return Object.values(cart).reduce(function(s,i){ return s+i.price*i.qty; }, 0);
    }
    function totalQty() {
        return Object.values(cart).reduce(function(s,i){ return s+i.qty; }, 0);
    }

    // ── Core add ────────────────────────────────────────
    function _doAdd(key, name, price, emoji, stock) {
        if (cart[key]) {
            if (cart[key].qty < stock) cart[key].qty++;
        } else {
            cart[key] = {
            name: name,
            price: price,
            qty: 1,
            stock: stock
        };
        }
        _updateUI();
    }

    function addToCart(id, name, priceHot, priceIce, emoji, stock, hasIceHot, varNote) {
        id = String(id);
        if (hasIceHot && priceIce) {
            _pending = { id:id, name:name, priceHot:priceHot, priceIce:priceIce,
                         emoji:emoji, stock:stock, varNote:varNote };
            openIhModal();
            return;
        }
        _doAdd(id, name, priceHot, emoji, stock);
    }

    function changeQty(id, delta) {
        id = String(id);
        // cari semua key berawal dari id ini
        Object.keys(cart).filter(function(k){ return k===id||k.startsWith(id+'_'); })
              .forEach(function(k){
                  var nq = cart[k].qty + delta;
                  if (nq<=0) delete cart[k];
                  else if (nq<=cart[k].stock) cart[k].qty = nq;
              });
        _updateUI();
    }

    function clearCart() {
        cart = {};
        _updateUI();
    }

    // ── UI update ────────────────────────────────────────
    function _updateUI() {
            // Simpan ke localStorage
        try { localStorage.setItem('kopi_ranting_cart', JSON.stringify(cart)); } catch(e) {}
            // Sync badge global
        if (typeof GlobalCart !== 'undefined') GlobalCart.updateBadges();

        var qty   = totalQty();
        var total = subtotal();

        // Cards
        document.querySelectorAll('[data-product-id]').forEach(function(card) {
            var id    = String(card.dataset.productId);
            var keys  = Object.keys(cart).filter(function(k){ return k===id||k.startsWith(id+'_'); });
            var inC   = keys.length > 0;
            var tQty  = keys.reduce(function(s,k){ return s+cart[k].qty; }, 0);
            var addBtns = card.querySelectorAll('[data-add-btn]');
            var qtyWrap = card.querySelector('[data-qty-wrap]');
            var qtyNum  = card.querySelector('[data-qty-num]');

            if (inC) {
                card.classList.add('in-cart');
                addBtns.forEach(function(b){ b.classList.add('hidden'); });
                if (qtyWrap) { qtyWrap.classList.remove('hidden'); qtyWrap.classList.add('block'); }
                if (qtyNum) qtyNum.textContent = tQty;
            } else {
                card.classList.remove('in-cart');
                addBtns.forEach(function(b){ b.classList.remove('hidden'); });
                if (qtyWrap) { qtyWrap.classList.add('hidden'); qtyWrap.classList.remove('block'); }
            }
        });

        // Bar
        var bar  = document.getElementById('sticky-cart-bar');
        var fab  = document.getElementById('cart-fab');
        var bdg  = document.getElementById('cart-badge');
        var cnt  = document.getElementById('cart-count-text');
        var tot  = document.getElementById('cart-total-text');
        var fbc  = document.getElementById('fab-count');

        if (bar) bar.style.display = qty>0?'block':'none';
        if (fab) fab.style.display = qty>0?'block':'none';
        if (bdg) bdg.textContent   = qty>9?'9+':qty;
        if (cnt) cnt.textContent   = qty;
        if (tot) tot.textContent   = fmt(total);
        if (fbc) fbc.textContent   = qty>9?'9+':qty;
    }

    // ── Ice/Hot modal ────────────────────────────────────
    function openIhModal() {
        if (!_pending) return;
        document.getElementById('ih-name').textContent      = _pending.name;
        document.getElementById('ih-price-hot').textContent = fmt(_pending.priceHot);
        document.getElementById('ih-price-ice').textContent = fmt(_pending.priceIce);

        var noteEl = document.getElementById('ih-note');
        var noteTx = document.getElementById('ih-note-text');
        if (_pending.varNote) {
            noteTx.textContent = _pending.varNote;
            noteEl.classList.remove('hidden');
        } else {
            noteEl.classList.add('hidden');
        }

        // Reset to Hot
        var hotR = document.querySelector('input[name="ih_choice"][value="hot"]');
        if (hotR) hotR.checked = true;
        updateIhConfirm();

        var modal = document.getElementById('ih-modal');
        var card  = document.getElementById('ih-card');
        modal.style.opacity       = '1';
        modal.style.pointerEvents = 'auto';
        card.style.transform      = 'translateY(0)';
        document.body.style.overflow = 'hidden';
    }

    // ── WA Modal ────────────────────────────────────────
    function openWaModal() {
        if (totalQty()===0) { alert('Pilih produk terlebih dahulu!'); return; }

        // Populate summary
        var sumEl = document.getElementById('wa-summary');
        if (sumEl) {
            sumEl.innerHTML = Object.values(cart).map(function(item) {
                return '<div class="flex items-center justify-between text-xs sm:text-sm gap-2">' +
                    '<span class="text-[#0D0D0D] font-medium flex items-center gap-1.5 min-w-0">' +
                    
                    '<span class="truncate">' + item.name + '</span>' +
                    '<span class="text-gray-400 flex-shrink-0">×' + item.qty + '</span>' +
                    '</span>' +
                    '<span class="font-bold text-[#E8591A] flex-shrink-0">' + fmt(item.price*item.qty) + '</span>' +
                    '</div>';
            }).join('');
        }
        var subEl = document.getElementById('wa-subtotal');
        if (subEl) subEl.textContent = fmt(subtotal());

        // Reset form
        var n = document.getElementById('wa-name');
        var a = document.getElementById('wa-address');
        var d = document.getElementById('wa-dist');
        if (n) n.value = '';
        if (a) a.value = '';
        if (d) d.value = '';

        var delR = document.querySelector('input[name="wa_method"][value="delivery"]');
        if (delR) delR.checked = true;
        handleWaMethod();
        waRecalc();

        var modal = document.getElementById('wa-modal');
        var card  = document.getElementById('wa-card');
        modal.style.display = 'flex';
        requestAnimationFrame(function() {
            requestAnimationFrame(function() {
                card.style.transform = 'translateY(0)';
            });
        });
        document.body.style.overflow = 'hidden';
    }

    function closeWaModal() {
        var modal = document.getElementById('wa-modal');
        var card  = document.getElementById('wa-card');
        card.style.transform = 'translateY(100%)';
        setTimeout(function() {
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }, 400);
    }

    function sendWhatsApp() {
        var method  = (document.querySelector('input[name="wa_method"]:checked')||{value:'delivery'}).value;
        var name    = (document.getElementById('wa-name').value||'').trim();
        var address = (document.getElementById('wa-address').value||'').trim();
        var km      = parseFloat(document.getElementById('wa-dist').value||0)||0;

        if (!name) { alert('Nama pemesan belum diisi!'); document.getElementById('wa-name').focus(); return; }
        if (method==='delivery'&&!address) { alert('Alamat belum diisi!'); document.getElementById('wa-address').focus(); return; }

        var sub    = subtotal();
        var ong    = method==='delivery'?getOngkir(km):0;
        var total  = sub+ong;
        var metode = method==='delivery'?'Diantar ke Rumah':'Ambil di Tempat';

        var msg = 'Halo, saya ingin pesan: \n━━━━━━━━━━━━━━━\n';
        Object.values(cart).forEach(function(i) {
            msg += '• *' + i.name + '* ×' + i.qty + ' = ' + fmt(i.price*i.qty) + '\n';
        });
        msg += '\n *Detail:*\nMetode  : ' + metode + '\nNama    : ' + name + '\n';
        if (method==='delivery') {
            msg += 'Alamat  : ' + address + '\nJarak   : ' + km + ' km\n';
        }
        msg += '\n *Biaya:*\n';
        Object.values(cart).forEach(function(i) {
            msg += i.name + ' ×' + i.qty + ': ' + fmt(i.price*i.qty) + '\n';
        });
        if (method==='delivery') msg += 'Ongkir (' + km + 'km): ' + fmt(ong) + '\n';
        msg += '━━━━━━━━━━━━━━━\n*Total: ' + fmt(total) + '* \n\nTerima kasih! <svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>';

        window.open('https://wa.me/' + WA + '?text=' + encodeURIComponent(msg), '_blank');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key==='Escape') { closeWaModal(); closeIhModal(); }
    });

    return {
        addToCart: addToCart,
        changeQty: changeQty,
        clearCart: clearCart,
        openWaModal: openWaModal,
        closeWaModal: closeWaModal,
        sendWhatsApp: sendWhatsApp,
        getPending: function(){ return _pending; },
        doAdd: _doAdd,
    };
})();

// Ice/Hot Modal
function openIhModal()  { /* handled by KR.addToCart */ }
function closeIhModal() {
    var modal = document.getElementById('ih-modal');
    var card  = document.getElementById('ih-card');
    card.style.transform      = 'translateY(100%)';
    modal.style.opacity       = '0';
    modal.style.pointerEvents = 'none';
    document.body.style.overflow = '';
}

function updateIhConfirm() {
    var choice = (document.querySelector('input[name="ih_choice"]:checked')||{value:'hot'}).value;
    var isHot  = choice === 'hot';

    var cardHot = document.getElementById('ih-card-hot');
    var cardIce = document.getElementById('ih-card-ice');
    var btn     = document.getElementById('ih-confirm-btn');

    if (cardHot) {
        cardHot.style.borderColor = isHot ? '#E8591A' : '#E5E7EB';
        cardHot.style.background  = isHot ? 'rgba(232,89,26,.05)' : '#fff';
    }
    if (cardIce) {
        cardIce.style.borderColor = !isHot ? '#3B82F6' : '#E5E7EB';
        cardIce.style.background  = !isHot ? 'rgba(59,130,246,.05)' : '#fff';
    }
    if (btn) {
        btn.textContent = (isHot ? 'Tambah Hot' : 'Tambah Ice') + ' ke Pesanan';
    }
}

function confirmIh() {
    var p = KR.getPending();
    if (!p) return;
    var choice = (document.querySelector('input[name="ih_choice"]:checked')||{value:'hot'}).value;
    var price  = choice==='ice' ? p.priceIce : p.priceHot;
    var label  = choice==='ice' ? 'Ice' : 'Hot';
    var key    = p.id + '_' + label.toLowerCase();
    KR.doAdd(key, p.name + ' (' + label + ')', price, p.emoji, p.stock);
    closeIhModal();
}

// WA Method toggle
function handleWaMethod() {
    var method = (document.querySelector('input[name="wa_method"]:checked')||{value:'delivery'}).value;
    var fields  = document.getElementById('wa-delivery-fields');
    var cd      = document.getElementById('wa-card-delivery');
    var cp      = document.getElementById('wa-card-pickup');
    var isDel   = method === 'delivery';

    // Tampilkan/sembunyikan form alamat+jarak
    if (fields) fields.style.display = isDel ? '' : 'none';

    // Style kartu aktif
    if (cd) {
        cd.style.borderColor = isDel ? '#E8591A' : '#E5E7EB';
        cd.style.background  = isDel ? 'rgba(232,89,26,.05)' : '#fff';
    }
    if (cp) {
        cp.style.borderColor = !isDel ? '#E8591A' : '#E5E7EB';
        cp.style.background  = !isDel ? 'rgba(232,89,26,.05)' : '#fff';
    }

    // Reset semua field saat ganti metode (biar kelihatan profesional)
    var nameEl    = document.getElementById('wa-name');
    var phoneEl   = document.getElementById('wa-phone');
    var patokanEl = document.getElementById('wa-patokan');
    if (nameEl)    nameEl.value    = '';
    if (phoneEl)   phoneEl.value   = '';
    if (patokanEl) patokanEl.value = '';

    // Reset alamat & GPS
    document.getElementById('wa-address').value = '';
    document.getElementById('wa-dist').value    = '0';

    var autoResult = document.getElementById('auto-result');
    if (autoResult) autoResult.classList.add('hidden');

    var gpsText = document.getElementById('btn-detect-gps-text');
    if (gpsText) gpsText.textContent = 'Klik untuk Deteksi Lokasi GPS';

    var gpsBtn = document.getElementById('btn-detect-gps');
    if (gpsBtn) gpsBtn.disabled = false;

    // Sembunyikan estimasi
    var estBox = document.getElementById('estimasi-box');
    if (estBox) estBox.classList.add('hidden');

    // Show/hide patokan
    var patokanWrap = document.getElementById('patokan-wrap');
    if (patokanWrap) patokanWrap.style.display = isDel ? '' : 'none';

    locationMode = 'auto';

    waRecalc();
}

function isValidPhone(phone) {
    // Indonesian phone: starts with 08 or +628 or 628, length 10-14 digits
    var cleaned = phone.replace(/[\s\-\.\(\)]/g, '');
    return /^(\+?62|0)8[0-9]{8,12}$/.test(cleaned);
}

function waRecalc() {
    var method   = (document.querySelector('input[name="wa_method"]:checked')||{value:'delivery'}).value;
    var km       = parseFloat((document.getElementById('wa-dist')||{value:'0'}).value||0) || 0;
    var subEl    = document.getElementById('wa-subtotal');
    var rowsEl   = document.getElementById('wa-cost-rows');
    var gtEl     = document.getElementById('wa-grand-total');
    var btn      = document.getElementById('wa-send-btn');
    var estBox   = document.getElementById('estimasi-box');
    var estText  = document.getElementById('estimasi-text');
    var nameV    = ((document.getElementById('wa-name')||{}).value||'').trim();
    var addrV    = ((document.getElementById('wa-address')||{}).value||'').trim();
    var phoneV   = ((document.getElementById('wa-phone')||{}).value||'').trim();
    var patokanV = ((document.getElementById('wa-patokan')||{}).value||'').trim();

    // Hitung biaya
    var sub = parseInt((subEl ? subEl.textContent : '').replace(/[^0-9]/g,'')) || 0;
    var ong = 0;
    if (method === 'delivery' && km > 0) {
        ong = km <= _ongkir.tier1_km ? _ongkir.tier1_price :
              km <= _ongkir.tier2_km ? _ongkir.tier2_price : _ongkir.tier3_price;
    }
    var tot = sub + ong;

    // Estimasi
    if (estBox && estText) {
        if (method === 'delivery' && km > 0) {
            estText.textContent = km <= _ongkir.tier1_km ? _ongkir.tier1_estimasi :
                                  km <= _ongkir.tier2_km ? _ongkir.tier2_estimasi : _ongkir.tier3_estimasi;
            estBox.classList.remove('hidden');
        } else {
            estBox.classList.add('hidden');
        }
    }

    // Rincian biaya
    if (rowsEl) {
        var html = '';
        document.querySelectorAll('#wa-summary > div').forEach(function(row) {
            var nEl = row.querySelector('span.font-medium');
            var pEl = row.querySelector('span.font-bold');
            if (nEl && pEl) {
                html += '<div class="flex justify-between text-xs sm:text-sm gap-2">' +
                    '<span class="text-gray-500 truncate">' + nEl.textContent.trim() + '</span>' +
                    '<span class="font-medium text-[#0D0D0D] flex-shrink-0">' + pEl.textContent + '</span>' +
                    '</div>';
            }
        });
        if (method === 'delivery') {
            html += '<div class="flex justify-between text-xs sm:text-sm gap-2">' +
                '<span class="text-gray-500">Ongkir (' + (km || '–') + ' km)</span>' +
                '<span class="font-medium text-[#0D0D0D] flex-shrink-0">Rp ' + ong.toLocaleString('id-ID') + '</span>' +
                '</div>';
        }
        rowsEl.innerHTML = html;
    }
    if (gtEl) gtEl.textContent = 'Rp ' + tot.toLocaleString('id-ID');

    // Validasi tombol
    var phoneOk = isValidPhone(phoneV);
    var valid;
    if (method === 'delivery') {
        valid = nameV.length > 0 && addrV.length > 0 && phoneOk && patokanV.length > 0;
    } else {
        valid = nameV.length > 0 && phoneOk;
    }
    if (btn) btn.disabled = !valid;
}


// ═══════════════════════════════════════════════════════
// FILTER ENGINE
// ═══════════════════════════════════════════════════════
(function() {
    var activeCat = 'all', activeSearch = '';
    var grid     = document.getElementById('products-grid');
    var noRes    = document.getElementById('no-results');
    var cards    = document.querySelectorAll('.product-card');
    var labelEl  = document.getElementById('active-label');
    var countEl  = document.getElementById('result-count');
    var searchEl = document.getElementById('search-input');
    var sideBtns = document.querySelectorAll('.filter-btn');
    var mobBtns  = document.querySelectorAll('.filter-btn-mobile');

    function apply() {
        var vis = 0;
        cards.forEach(function(c) {
            var matchCat = activeCat==='all' || c.dataset.category===activeCat;
            var matchS   = !activeSearch ||
                           (c.dataset.name||'').includes(activeSearch) ||
                           (c.dataset.categoryName||'').includes(activeSearch);
            if (matchCat && matchS) {
                c.classList.remove('hidden-card','hiding'); c.classList.add('showing'); vis++;
            } else {
                c.classList.add('hiding'); c.classList.remove('showing');
                setTimeout(function(){ if(c.classList.contains('hiding')){ c.classList.add('hidden-card'); c.classList.remove('hiding'); } }, 220);
            }
        });
        if (labelEl) {
            var n = 'Semua Menu';
            if (activeCat!=='all') { var ab=document.querySelector('.filter-btn.active-filter'); if(ab&&ab.dataset.name) n=ab.dataset.name; }
            if (activeSearch) n = 'Hasil Pencarian';
            labelEl.textContent = n;
        }
        if (countEl) { countEl.style.opacity=0; setTimeout(function(){ countEl.textContent=vis+' produk ditemukan'; countEl.style.opacity=1; countEl.style.transition='opacity .2s'; },150); }
        setTimeout(function() {
            var actual = document.querySelectorAll('.product-card:not(.hidden-card)').length;
            if(grid) grid.classList.toggle('hidden', actual===0);
            if(noRes) { noRes.classList.toggle('hidden', actual>0); noRes.classList.toggle('flex', actual===0); }
        }, 250);
    }

    function sync(f) {
        sideBtns.forEach(function(b){ b.classList.toggle('active-filter', b.dataset.filter===f); });
        mobBtns.forEach(function(b){ b.classList.toggle('active-filter-mobile', b.dataset.filter===f); });
    }

    sideBtns.forEach(function(b){ b.addEventListener('click', function(){ activeCat=this.dataset.filter; activeSearch=''; if(searchEl) searchEl.value=''; sync(activeCat); apply(); }); });
    mobBtns.forEach(function(b){ b.addEventListener('click', function(){ activeCat=this.dataset.filter; activeSearch=''; if(searchEl) searchEl.value=''; sync(activeCat); apply(); }); });

    var st;
    if (searchEl) {
        searchEl.addEventListener('input', function(){ clearTimeout(st); st=setTimeout(function(){ activeSearch=searchEl.value.toLowerCase().trim(); if(activeSearch){ activeCat='all'; sync('all'); } apply(); },220); });
        searchEl.addEventListener('keydown', function(e){ if(e.key==='Escape'){ this.value=''; activeSearch=''; apply(); } });
    }

    window.resetFilter = function(){ activeCat='all'; activeSearch=''; if(searchEl) searchEl.value=''; sync('all'); apply(); };
    cards.forEach(function(c){ c.classList.add('showing'); });
})();


// Patch sendWhatsApp untuk include metode pembayaran
var _origSendWA = KR.sendWhatsApp.bind(KR);
KR.sendWhatsApp = function() {
    var payLabel = 'QRIS';
    var method  = (document.querySelector('input[name="wa_method"]:checked')||{value:'delivery'}).value;
    var name    = (document.getElementById('wa-name').value||'').trim();
    var address = (document.getElementById('wa-address').value||'').trim();
    var km      = parseFloat(document.getElementById('wa-dist').value||0)||0;
    var phone   = (document.getElementById('wa-phone')||{value:''}).value||'';

    if (!name) { alert('Nama pemesan belum diisi!'); document.getElementById('wa-name').focus(); return; }
    if (method==='delivery' && !address) { alert('Alamat belum diisi!'); document.getElementById('wa-address').focus(); return; }

    var subText = ((document.getElementById('wa-subtotal')||{}).textContent||'').replace(/[^0-9]/g,'');
    var sub     = parseInt(subText)||0;
    var ong     = method==='delivery' ? (km<=0?0:km<=_ongkir.tier1_km?_ongkir.tier1_price:km<=_ongkir.tier2_km?_ongkir.tier2_price:_ongkir.tier3_price) : 0;
    var total   = sub + ong;

    // Kumpulkan items dari cart localStorage
    var cartData = {};
    try { cartData = JSON.parse(localStorage.getItem('kopi_ranting_cart') || '{}'); } catch(e) {}

    var items = Object.values(cartData).map(function(item) {
        var nameParts = item.name.split(' (');
        return {
            name:    nameParts[0],
            variant: nameParts[1] ? nameParts[1].replace(')', '') : null,
            price:   item.price,
            qty:     item.qty,
        };
    });

    // Disable tombol
    var btn = document.getElementById('wa-send-btn');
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
            patokan:          (document.getElementById('wa-patokan')||{value:''}).value||'',
            notes:            '',
        })
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
        if (data.success) {
            // Buka WA
            window.open(data.wa_url, '_blank');

            // Clear cart
            localStorage.removeItem('kopi_ranting_cart');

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
};

// ── Global helpers ───────────────────────────────────────────
function handleAddToCart(id, name, priceHot, priceIce, emoji, stock, hasIceHot, varNote) {
    KR.addToCart(id, name, priceHot, priceIce, emoji, stock, hasIceHot, varNote);
}

// ── Menu Cart Modal ──
function openMenuCartModal() {
    var cart = KR._getCart ? KR._getCart() : {};

    // Ambil data cart dari localStorage
    var cartData = {};
    try {
        var saved = localStorage.getItem('kopi_ranting_cart');
        if (saved) cartData = JSON.parse(saved);
    } catch(e) {}

    var items = Object.entries(cartData);
    var qty   = items.reduce(function(s, [,i]){ return s+i.qty; }, 0);
    var total = items.reduce(function(s, [,i]){ return s+i.price*i.qty; }, 0);

    document.getElementById('menu-modal-count').textContent = qty;
    document.getElementById('menu-modal-total').textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');

    var container = document.getElementById('menu-cart-items');
    if (items.length === 0) {
        container.innerHTML = '<div class="text-center py-10 text-gray-400"><p class="text-4xl mb-2"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg></p><p class="text-sm">Keranjang kosong</p></div>';
    } else {
        container.innerHTML = items.map(function([key, item]) {
            return '<div class="flex items-center justify-between gap-3 p-3 bg-[#FAF6F1] rounded-2xl border border-[#F0E9DF]">' +
                '<div class="flex items-center gap-3 min-w-0">' +
                
                '<div class="min-w-0">' +
                '<p class="text-sm font-semibold text-[#0D0D0D] truncate">' + item.name + '</p>' +
                '<p class="text-xs text-[#E8591A] font-bold">Rp ' + Math.round(item.price).toLocaleString('id-ID') + '</p>' +
                '</div>' +
                '</div>' +
                '<div class="flex items-center gap-2 flex-shrink-0">' +
                '<button onclick="menuCartChangeQty(\'' + key + '\', -1)" class="w-7 h-7 bg-white rounded-lg border border-gray-200 flex items-center justify-center font-bold text-gray-600 hover:bg-red-50 hover:text-red-500 transition-colors">−</button>' +
                '<span class="w-6 text-center font-bold text-sm">' + item.qty + '</span>' +
                '<button onclick="menuCartChangeQty(\'' + key + '\', 1)" class="w-7 h-7 bg-[#E8591A] rounded-lg flex items-center justify-center font-bold text-white hover:bg-[#C44A10] transition-colors">+</button>' +
                '</div>' +
                '</div>';
        }).join('');
    }

    var modal = document.getElementById('menu-cart-modal');
    var card  = document.getElementById('menu-cart-card');
    modal.style.display = 'flex';
    requestAnimationFrame(function(){
        requestAnimationFrame(function(){
            card.style.transform = 'translateY(0)';
        });
    });
    document.body.style.overflow = 'hidden';
}

function closeMenuCartModal() {
    var modal = document.getElementById('menu-cart-modal');
    var card  = document.getElementById('menu-cart-card');
    card.style.transform = 'translateY(100%)';
    setTimeout(function(){
        modal.style.display = 'none';
        document.body.style.overflow = '';
    }, 400);
}

function menuCartChangeQty(key, delta) {
    // Gunakan KR.changeQty untuk key yang mengandung _ (varian)
    var baseId = key.includes('_') ? key.split('_')[0] : key;
    if (delta < 0) {
        KR.changeQty(key.includes('_') ? key : baseId, delta);
    } else {
        KR.changeQty(key.includes('_') ? key : baseId, delta);
    }
    // Refresh modal
    setTimeout(function(){ openMenuCartModal(); }, 50);
}

// ═══ LOCATION MODE SYSTEM ═══
var locationMode = 'auto';
var CAFE_LAT_MENU = -6.5299736;
var CAFE_LNG_MENU = 110.7448057;


function detectLocationAuto() {
    if (!navigator.geolocation) {
        alert('Browser tidak mendukung GPS. Pastikan izin lokasi diaktifkan.');
        // GPS not available - user sees alert above
        return;
    }

    var btn  = document.getElementById('btn-detect-gps');
    var text = document.getElementById('btn-detect-gps-text');
    btn.disabled = true;
    btn.classList.add('opacity-70');
    text.textContent = 'Mendeteksi lokasi...';

    navigator.geolocation.getCurrentPosition(
        function(position) {
            var lat = position.coords.latitude;
            var lng = position.coords.longitude;
            var km  = Math.round(haversineMenu(CAFE_LAT_MENU, CAFE_LNG_MENU, lat, lng) * 10) / 10;

            // Set hidden fields
            document.getElementById('wa-dist').value = km;

            // Tampilkan hasil
            var result   = document.getElementById('auto-result');
            var addrDisp = document.getElementById('auto-address-display');
            var distDisp = document.getElementById('auto-distance-display');

            distDisp.textContent = 'Jarak: ' + km + ' km dari Kopi Ranting';
            addrDisp.textContent = 'Memuat nama lokasi...';
            result.classList.remove('hidden');

            btn.classList.remove('opacity-70');
            btn.disabled = false;
            text.textContent = 'Lokasi Terdeteksi — Klik untuk Refresh';

            // Reverse geocode untuk nama alamat
            fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng, {
                headers: { 'Accept-Language': 'id' }
            })
            .then(function(r){ return r.json(); })
            .then(function(data){
                var addr = '';
                if (data.address) {
                    var parts = [];
                    if (data.address.road)        parts.push(data.address.road);
                    if (data.address.village || data.address.suburb) parts.push(data.address.village || data.address.suburb);
                    if (data.address.city || data.address.town || data.address.county) parts.push(data.address.city || data.address.town || data.address.county);
                    addr = parts.join(', ');
                }
                if (!addr) addr = data.display_name ? data.display_name.split(',').slice(0,3).join(',') : 'Lokasi terdeteksi';
                addrDisp.textContent = addr;
                document.getElementById('wa-address').value = addr;
            })
            .catch(function(){
                addrDisp.textContent = 'Koordinat: ' + lat.toFixed(5) + ', ' + lng.toFixed(5);
                document.getElementById('wa-address').value = 'Koordinat: ' + lat.toFixed(5) + ', ' + lng.toFixed(5);
            });

            waRecalc();
        },
        function(error) {
            btn.disabled = false;
            btn.classList.remove('opacity-70');
            text.textContent = 'Klik untuk Deteksi Lokasi GPS';

            var msgs = {
                1: 'Izin lokasi ditolak. Aktifkan GPS di browser lalu coba lagi, atau gunakan mode Manual.',
                2: 'Lokasi tidak tersedia. Coba lagi atau gunakan mode Manual.',
                3: 'Timeout. Coba lagi atau gunakan mode Manual.'
            };
            alert(msgs[error.code] || 'Gagal mendeteksi lokasi. Gunakan mode Manual.');
            // manual mode removed - show alert instead
            alert('GPS tidak tersedia. Pastikan izin lokasi diaktifkan di browser Anda.');
        },
        { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
    );
}

function resetAutoLocation() {
    document.getElementById('auto-result').classList.add('hidden');
    document.getElementById('btn-detect-gps-text').textContent = 'Klik untuk Deteksi Lokasi GPS';
    document.getElementById('wa-address').value = '';
    document.getElementById('wa-dist').value = '0';
    document.getElementById('btn-detect-gps').disabled = false;
    document.getElementById('estimasi-box').classList.add('hidden');
    waRecalc();
}


function haversineMenu(lat1, lng1, lat2, lng2) {
    var R    = 6371;
    var dLat = (lat2 - lat1) * Math.PI / 180;
    var dLng = (lng2 - lng1) * Math.PI / 180;
    var a    = Math.sin(dLat/2) * Math.sin(dLat/2) +
               Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
               Math.sin(dLng/2) * Math.sin(dLng/2);
    return R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
}

function resetLocation() {
    var detected   = document.getElementById('location-detected');
    var manualWrap = document.getElementById('manual-distance-wrap');
    var distInput  = document.getElementById('wa-dist');
    var btn        = document.getElementById('btn-detect-location');
    var text       = document.getElementById('btn-detect-text');

    if (detected)   detected.classList.add('hidden');
    if (manualWrap) manualWrap.classList.remove('hidden');
    if (distInput)  distInput.value = '';

    btn.classList.remove('bg-green-50', 'border-green-300', 'text-green-700');
    btn.classList.add('bg-blue-50', 'border-blue-200', 'text-blue-700');
    text.textContent = 'Deteksi Lokasi Otomatis';

    waRecalc();
}

// Haversine formula — hitung jarak 2 koordinat dalam km
function haversineDistance(lat1, lng1, lat2, lng2) {
    var R = 6371; // radius bumi km
    var dLat = toRad(lat2 - lat1);
    var dLng = toRad(lng2 - lng1);
    var a = Math.sin(dLat/2) * Math.sin(dLat/2) +
            Math.cos(toRad(lat1)) * Math.cos(toRad(lat2)) *
            Math.sin(dLng/2) * Math.sin(dLng/2);
    var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
    return R * c;
}

function toRad(deg) {
    return deg * (Math.PI / 180);
}

// Reverse geocoding pakai Nominatim (gratis, tanpa API key)
function reverseGeocode(lat, lng, callback) {
    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lng + '&addressdetails=1', {
        headers: { 'Accept-Language': 'id' }
    })
    .then(function(r){ return r.json(); })
    .then(function(data){
        if (data && data.display_name) {
            // Ambil bagian singkat dari alamat
            var parts = data.display_name.split(',');
            var short = parts.slice(0, 3).join(',').trim();
            callback(short);
        }
    })
    .catch(function(){ callback(null); });
}

</script>
@endpush

@endsection