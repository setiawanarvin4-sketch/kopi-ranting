{{-- FILE: resources/views/layouts/app.blade.php — GANTI SELURUH ISI --}}
<!DOCTYPE html>
<html lang="id" class="scroll-smooth overflow-x-hidden">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_desc', 'Kopi Ranting — Kopi berkualitas tinggi dengan suasana hangat dan nyaman.')">
    <title>@yield('title', 'Kopi Ranting') | Kopi Ranting</title>
    <link rel="icon" href="/images/logo.png" type="image/png">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
    <style>
        /* Navbar scroll effect */
        #navbar {
            transition: background .4s ease, box-shadow .4s ease, padding .3s ease;
        }

        /* Navbar untuk halaman berlatar terang (tanpa hero gelap) */
        #navbar.navbar-solid,
        #navbar.scrolled {
            background: rgba(255, 255, 255, 1);
            backdrop-filter: blur(12px);
            box-shadow: 0 1px 20px rgba(0, 0, 0, .08);
        }

        #navbar.scrolled .nav-link,
        #navbar.navbar-solid .nav-link {
            color: #1A1A1A;
        }

        #navbar.scrolled .nav-link:hover,
        #navbar.navbar-solid .nav-link:hover {
            color: #E8591A;
        }

        #navbar.scrolled .nav-logo-text,
        #navbar.navbar-solid .nav-logo-text {
            color: #1A1A1A;
        }

        #navbar.scrolled .nav-logo-span,
        #navbar.navbar-solid .nav-logo-span {
            color: #E8591A;
        }

        #navbar.scrolled .nav-cta,
        #navbar.navbar-solid .nav-cta {
            background: #E8591A;
            color: #fff;
            border-color: transparent;
        }

        #navbar.scrolled .nav-cart-btn,
        #navbar.navbar-solid .nav-cart-btn {
            background: rgba(0, 0, 0, 0.06);
            border-color: rgba(0, 0, 0, 0.15);
            color: #1A1A1A !important;
        }

        #navbar.scrolled .nav-cart-btn svg,
        #navbar.navbar-solid .nav-cart-btn svg {
            stroke: #1A1A1A;
        }

        #navbar.scrolled .nav-cart-btn span:not(.cart-badge-count),
        #navbar.navbar-solid .nav-cart-btn span:not(.cart-badge-count) {
            color: #1A1A1A;
        }

        #navbar.scrolled .hline,
        #navbar.navbar-solid .hline {
            background: #1A1A1A;
        }

        /* Hamburger selalu terlihat */
        #hamburger {
            background: transparent;
            border: none;
            border-radius: 0;
            padding: 8px;
        }

        #hamburger .hline {
            background: white !important;
            display: block !important;
            height: 2px !important;
            width: 24px !important;
            margin: 3px 0 !important;
        }

        #navbar.scrolled #hamburger .hline,
        #navbar.navbar-solid #hamburger .hline {
            background: #1A1A1A !important;
        }

        .nav-tracking-btn {
            height: 42px;
            padding: 0 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 9999px;

            background: rgba(255, 255, 255, .12);
            border: 1px solid rgba(255, 255, 255, .15);

            backdrop-filter: blur(10px);

            color: white;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;

            transition: all .25s ease;
        }

        .nav-tracking-btn:hover {
            background: rgba(255, 255, 255, .18);
        }

        #navbar.scrolled .nav-tracking-btn,
        #navbar.navbar-solid .nav-tracking-btn {
            background: rgba(0, 0, 0, .06);
            border-color: rgba(0, 0, 0, .15);
            color: #1A1A1A;
        }

        /* Mobile icon warna gelap saat navbar-solid */
        #navbar.navbar-solid .mobile-icon,
        #navbar.scrolled .mobile-icon {
            color: #1A1A1A !important;
        }
        #navbar.navbar-solid .mobile-icon svg,
        #navbar.scrolled .mobile-icon svg {
            stroke: #1A1A1A !important;
            color: #1A1A1A !important;
        }
    </style>

    <style>
        /* Prevent horizontal overflow from AOS animations and decorative elements */
        html, body {
            overflow-x: hidden !important;
            max-width: 100% !important;
        }
        /* Clip all sections to viewport width */
        section, .section-wrap {
            max-width: 100vw;
            overflow-x: hidden;
        }
        /* AOS fix: clip animated elements before they animate in */
        [data-aos] {
            overflow: visible;
        }
        /* Prevent scale transforms from creating scrollbar */
        img {
            max-width: 100%;
        }
        /* Fix iOS Safari bounce scrolling horizontal */
        body {
            position: relative;
            width: 100%;
        }
        /* AOS: limit translate pada mobile agar tidak keluar viewport */
        @media (max-width: 768px) {
            [data-aos="fade-left"],
            [data-aos="fade-right"],
            [data-aos="slide-left"],
            [data-aos="slide-right"] {
                transform: none !important;
                opacity: 1 !important;
                transition: opacity 0.6s ease !important;
            }
            [data-aos="fade-left"].aos-animate,
            [data-aos="fade-right"].aos-animate,
            [data-aos="slide-left"].aos-animate,
            [data-aos="slide-right"].aos-animate {
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>
</head>

<body class="bg-[#FAF6F1] overflow-x-hidden antialiased">

    {{-- ═══════════════════════════════════
     NAVBAR
═══════════════════════════════════ --}}
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 px-4 sm:px-6 lg:px-8 py-4 @yield('navbar_extra_class')">
        <div class="max-w-7xl mx-auto flex items-center justify-between">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group z-10 flex-shrink-0">
                <img src="{{ asset('images/logo.png') }}" alt="Logo Kopi Ranting"
                    class="w-10 h-10 object-contain rounded-full
            group-hover:scale-110 transition-transform duration-300
            shadow-lg shadow-[#E8591A]/30 flex-shrink-0">
                <div class="leading-none">
                    <span class="nav-logo-text block font-bold text-lg text-white transition-colors duration-300"
                        style="font-family:'Cormorant Garamond',serif;">
                        Kopi <span class="nav-logo-span text-[#E8591A]">Ranting</span>
                    </span>
                    <span
                        class="nav-logo-text text-[9px] tracking-[0.2em] uppercase text-white/40
                             transition-colors duration-300 hidden sm:block">
                        Est. 2026
                    </span>
                </div>
            </a>

            {{-- Desktop Links --}}
            <div class="hidden lg:flex items-center gap-0.5">
                @foreach ([['route' => 'home', 'label' => 'Home'], ['route' => 'menu', 'label' => 'Menu'], ['route' => 'promo', 'label' => 'Promo'], ['route' => 'gallery', 'label' => 'Galeri'], ['route' => 'about', 'label' => 'About'], ['route' => 'contact', 'label' => 'Contact']] as $link)
                    <a href="{{ route($link['route']) }}"
                        class="nav-link relative px-3 xl:px-4 py-2 text-sm font-medium text-white/80
                      hover:text-white transition-colors duration-200 group">
                        {{ $link['label'] }}
                        <span
                            class="absolute bottom-0 left-3 xl:left-4 right-3 xl:right-4 h-px bg-[#E8591A]
                             transition-transform duration-300
                             {{ request()->routeIs($link['route']) ? 'scale-x-100' : 'scale-x-0 group-hover:scale-x-100' }}">
                        </span>
                    </a>
                @endforeach
            </div>


            {{-- Desktop CTA --}}
            <div class="hidden lg:flex items-center gap-3">

                {{-- Tombol Keranjang --}}
                <button type="button" onclick="GlobalCart.open()" class="nav-tracking-btn">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>

                    <span id="nav-cart-count"
                        class="cart-badge-count absolute -top-1.5 -right-1.5 w-5 h-5
                     bg-[#E8591A] text-white text-[9px] font-black rounded-full
                     flex items-center justify-center hidden border-2 border-white">0</span>
                </button>

                {{-- Tombol Tracking --}}
                <button type="button" onclick="openTrackingModal()" class="nav-tracking-btn">

                    Cek Pesanan

                </button>

                {{-- Pesan Sekarang --}}
                <a href="{{ route('menu') }}"
                    class="nav-cta inline-flex items-center gap-2 text-sm font-semibold
              bg-[#E8591A] text-white px-5 py-2 rounded-full
              hover:bg-[#C44A10] transition-all duration-300 shadow-lg shadow-[#E8591A]/30">
                    Pesan Sekarang
                </a>
            </div>

            {{-- Mobile Cart + Tracking --}}
            <div class="lg:hidden flex items-center gap-2 mr-1">
                <button type="button" onclick="GlobalCart.open()" class="mobile-icon relative p-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span
                        class="cart-badge-count absolute top-0 right-0 w-4 h-4 bg-[#E8591A] text-white
                     text-[8px] font-black rounded-full flex items-center justify-center hidden">0</span>
                </button>
                <button type="button" onclick="openTrackingModal()" class="mobile-icon relative p-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </button>
            </div>

            {{-- Mobile Hamburger --}}
            <button id="hamburger"
                class="lg:hidden z-50 relative flex-shrink-0 flex flex-col justify-center items-center w-10 h-10"
                aria-label="Toggle menu">
                <span class="hline block h-[2px] w-6 bg-white rounded-full transition-all duration-300"></span>
                <span class="hline block h-[2px] w-6 bg-white rounded-full transition-all duration-300"></span>
                <span class="hline block h-[2px] w-6 bg-white rounded-full transition-all duration-300"></span>
            </button>
        </div>
    </nav>

    {{-- Mobile Menu Fullscreen --}}
    <div id="mobile-menu"
        class="lg:hidden fixed inset-0 z-40 flex flex-col justify-center items-center
            bg-[#0D0D0D]/98 backdrop-blur-xl
            opacity-0 pointer-events-none transition-all duration-400"
        style="transform:translateX(100%);">

        <nav class="flex flex-col items-center gap-4 w-full px-8">
            @foreach ([['route' => 'home', 'label' => 'Home'], ['route' => 'menu', 'label' => 'Menu'], ['route' => 'promo', 'label' => 'Promo'], ['route' => 'gallery', 'label' => 'Galeri'], ['route' => 'about', 'label' => 'About'], ['route' => 'contact', 'label' => 'Contact']] as $link)
                <a href="{{ route($link['route']) }}"
                    class="text-3xl font-bold text-white hover:text-[#E8591A] transition-colors duration-200
                  {{ request()->routeIs($link['route']) ? 'text-[#E8591A]' : '' }}"
                    style="font-family:'Cormorant Garamond',serif;">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <a href="{{ route('menu') }}"
            class="mt-8 inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10]
              text-white font-bold text-sm px-8 py-3.5 rounded-full
              transition-all duration-200 shadow-lg shadow-[#E8591A]/30">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Pesan Sekarang
        </a>

        <p class="text-white/15 text-xs tracking-[0.3em] uppercase mt-8">Kopi Ranting · Est. 2023</p>
    </div>

    {{-- ═══════════════════════════════════
     MAIN
═══════════════════════════════════ --}}
    <main>
        @yield('content')
    </main>

    {{-- ═══════════════════════════════════
     FOOTER DINAMIS
═══════════════════════════════════ --}}
    @include('partials.footer')

    {{-- AOS --}}
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        // Override AOS offset untuk mencegah horizontal scroll di mobile
document.documentElement.style.overflowX = 'hidden';
document.body.style.overflowX = 'hidden';
AOS.init({
            duration: 650,
            easing: 'ease-out-cubic',
            once: true,
            offset: 60
        });
    </script>

    {{-- Navbar + Mobile Menu Script --}}
    <script>
        (function() {
                var navbar = document.getElementById('navbar');
                var hamburger = document.getElementById('hamburger');
                var mobileMenu = document.getElementById('mobile-menu');
                var lines = hamburger.querySelectorAll('.hline');
                var menuOpen = false;

                // Scroll handler
                function onScroll() {
                    if (window.scrollY > 60) {
                        navbar.classList.add('scrolled');
                    } else {
                        if (!menuOpen) navbar.classList.remove('scrolled');
                        // navbar-solid tidak pernah dihapus oleh scroll
                    }
                }
                window.addEventListener('scroll', onScroll, {
                    passive: true
                });
                onScroll(); // run on load

                // Toggle mobile menu
                hamburger.addEventListener('click', function () {
    menuOpen = !menuOpen;

    if (menuOpen) {

        // OPEN
        mobileMenu.style.transform = 'translateX(0)';
        mobileMenu.style.opacity = '1';
        mobileMenu.style.pointerEvents = 'auto';

        navbar.classList.add('scrolled');

        lines[0].style.transform = 'translateY(7px) rotate(45deg)';
        lines[1].style.opacity = '0';
        lines[2].style.transform = 'translateY(-7px) rotate(-45deg)';

        document.body.style.overflow = 'hidden';

    } else {

        // CLOSE
        mobileMenu.style.transform = 'translateX(100%)';
        mobileMenu.style.opacity = '0';
        mobileMenu.style.pointerEvents = 'none';

        if (window.scrollY <= 60) {
            navbar.classList.remove('scrolled');
        }

        lines[0].style.transform = '';
        lines[1].style.opacity = '';
        lines[2].style.transform = '';

        document.body.style.overflow = '';
    }
});

            // Close menu on link click
            mobileMenu.querySelectorAll('a').forEach(function(link) {
                link.addEventListener('click', function() {
                    menuOpen = false;
                    mobileMenu.style.transform = 'translateX(100%)';
                    mobileMenu.style.opacity = '0';
                    mobileMenu.style.pointerEvents = 'none';
                    if (window.scrollY <= 60) navbar.classList.remove('scrolled');
                    lines[0].style.transform = '';
                    lines[1].style.opacity = '';
                    lines[2].style.transform = '';
                    document.body.style.overflow = '';
                });
            });
        })();
    </script>

    <script src="{{ asset('js/cart-sync.js') }}"></script>
    <script>
        // Update cart badge di navbar saat halaman load
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof CartSync !== 'undefined') {
                CartSync.updateBadges();
            }
        });
    </script>
    {{-- ═══════════════════════════════════
     GLOBAL CART DRAWER
     Bisa dibuka dari halaman manapun
═══════════════════════════════════ --}}
    <div id="global-cart-overlay" class="fixed inset-0 z-[200] hidden">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="GlobalCart.close()"></div>

        <div id="global-cart-drawer"
            class="absolute right-0 top-0 bottom-0 w-full sm:max-w-md bg-white shadow-2xl
                flex flex-col"
            style="transform:translateX(100%);transition:transform .35s cubic-bezier(0.34,1.1,0.64,1);">

            {{-- Header --}}
            <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
                <div>
                    <h3 class="font-bold text-[#0D0D0D]">Keranjang Kamu</h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        <span id="gc-count">0</span> item
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="GlobalCart.clear()" id="gc-clear-btn"
                        class="hidden text-xs text-gray-400 hover:text-red-500 transition-colors px-3 py-1.5 rounded-lg hover:bg-red-50">
                        Hapus Semua
                    </button>
                    <button onclick="GlobalCart.close()"
                        class="w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center hover:bg-gray-200 transition-colors">
                        <svg width="14" height="14" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Items --}}
            <div id="gc-items" class="flex-1 overflow-y-auto px-5 py-4">
                {{-- Diisi oleh JavaScript --}}
            </div>

            {{-- Empty state --}}
            <div id="gc-empty"
                class="hidden flex-1 flex flex-col items-center justify-center text-center px-5 py-16">
                <div class="text-6xl mb-4"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
                <p class="font-bold text-lg text-[#0D0D0D] mb-2" style="font-family:'Cormorant Garamond',serif;">
                    Keranjang Kosong</p>
                <p class="text-gray-400 text-sm mb-6">Yuk pilih menu favoritmu!</p>
                <a href="{{ route('menu') }}" onclick="GlobalCart.close()"
                    class="bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm
                      px-6 py-3 rounded-2xl transition-colors">
                    Lihat Menu
                </a>
            </div>

            {{-- Footer --}}
            <div id="gc-footer" class="hidden border-t border-gray-100 px-5 py-4 bg-white">
                <div class="flex justify-between items-center mb-4">
                    <span class="font-bold text-[#0D0D0D]">Total</span>
                    <span id="gc-total" class="font-black text-[#E8591A] text-xl">Rp 0</span>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('menu') }}" onclick="GlobalCart.close()"
                        class="flex items-center justify-center text-sm font-semibold
                          border-2 border-[#E8591A] text-[#E8591A] py-3 rounded-2xl
                          hover:bg-[#E8591A]/5 transition-colors">
                        + Tambah Menu
                    </a>
                    <button onclick="GlobalCart.checkout()"
                        class="flex items-center justify-center gap-2 text-sm font-bold
                               bg-[#E8591A] hover:bg-[#C44A10] text-white py-3 rounded-2xl
                               transition-colors shadow-lg shadow-[#E8591A]/30">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                        </svg>
                        Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Mobile floating cart button (semua halaman kecuali menu & promo) --}}
    <div id="global-fab" class="fixed right-4 bottom-6 z-50 lg:hidden hidden">
        <button onclick="GlobalCart.open()"
            class="relative w-14 h-14 bg-[#E8591A] rounded-full shadow-xl shadow-[#E8591A]/40
                   flex items-center justify-center text-white active:scale-95 transition-all">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span id="global-fab-count"
                class="cart-badge-count absolute -top-1 -right-1 w-5 h-5 bg-white text-[#E8591A]
                     text-[9px] font-black rounded-full flex items-center justify-center
                     border-2 border-[#E8591A] hidden">0</span>
        </button>
    </div>

    {{-- ═══ TRACKING MODAL ═══ --}}
    <div id="tracking-modal" style="display:none;" class="fixed inset-0 z-[200] flex items-center justify-center">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="closeTrackingModal()"></div>
        <div class="relative bg-white rounded-3xl shadow-2xl pointer-events-auto mx-4"
            style="width:100%; max-width:400px; animation: modalPop .3s cubic-bezier(0.34,1.56,0.64,1);">

            <button onclick="closeTrackingModal()"
                class="absolute top-4 right-4 w-8 h-8 bg-gray-100 rounded-full
                       flex items-center justify-center hover:bg-gray-200 transition-colors">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="px-6 pt-6 text-center mb-6">
                <div class="w-14 h-14 bg-[#E8591A]/10 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <svg class="w-7 h-7 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                    </svg>
                </div>
                <h3 class="font-bold text-xl text-[#0D0D0D]" style="font-family:'Cormorant Garamond',serif;">Cek
                    Status Pesanan</h3>
                <p class="text-gray-400 text-sm mt-1">Masukkan nomor order kamu</p>
            </div>

            <div class="px-6 space-y-3">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-400 mb-1.5">
                        Nomor Order
                    </label>
                    <input type="text" id="tracking-input" placeholder="Contoh: KR-20240531-001"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-3 text-sm
                              focus:outline-none focus:border-[#E8591A] transition-colors text-center
                              font-mono tracking-wider uppercase"
                        onkeydown="if(event.key==='Enter') goTracking()">
                </div>
                <p id="tracking-error" class="hidden text-xs text-red-500 text-center">
                    Nomor order tidak valid. Format: KR-YYYYMMDD-XXX
                </p>
                <button onclick="goTracking()"
                    class="w-full bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold
                           py-3 rounded-2xl transition-all active:scale-95">
                    Cek Pesanan →
                </button>
            </div>

            <div class="mt-4 pt-4 pb-6 border-t border-gray-100 text-center">
                <p class="text-xs text-gray-400">
                    Nomor order dikirim
                    <br>ke WhatsApp setelah pemesanan</br>
                </p>
            </div>
        </div>
    </div>

    <style>
        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(0.85) translateY(20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
    </style>

    <script>
        function openTrackingModal() {
            var modal = document.getElementById('tracking-modal');
            var input = document.getElementById('tracking-input');
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            setTimeout(function() {
                if (input) input.focus();
            }, 100);
        }

        function closeTrackingModal() {
            document.getElementById('tracking-modal').style.display = 'none';
            document.body.style.overflow = '';
            document.getElementById('tracking-error').classList.add('hidden');
            document.getElementById('tracking-input').value = '';
        }

        function goTracking() {
            var val = (document.getElementById('tracking-input').value || '').trim().toUpperCase();
            var err = document.getElementById('tracking-error');

            if (!val) {
                err.textContent = 'Masukkan nomor order terlebih dahulu.';
                err.classList.remove('hidden');
                return;
            }

            // Validasi format KR-YYYYMMDD-XXX
            if (!/^KR-\d{8}-\d{3}$/.test(val)) {
                err.textContent = 'Format salah. Contoh: KR-20240531-001';
                err.classList.remove('hidden');
                return;
            }

            err.classList.add('hidden');
            window.location.href = '/order/tracking/' + val;
        }

        // Tutup modal dengan ESC
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeTrackingModal();
        });
    </script>

    {{-- Global Cart Script --}}
    <script src="{{ asset('js/cart-sync.js') }}"></script>
    <script>
        var GlobalCart = (function() {
            var WA = '{{ \App\Models\Setting::get('whatsapp_number', '6281234567890') }}';
            var menuUrl = '{{ route('menu') }}';
            var orderUrl = '{{ route('order.store') }}';
            var csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            var currentPage =
                '{{ request()->routeIs('menu') ? 'menu' : (request()->routeIs('promo') ? 'promo' : 'other') }}';

            function fmt(n) {
                return 'Rp ' + Math.round(n || 0).toLocaleString('id-ID');
            }

            function getCart() {
                try {
                    return JSON.parse(localStorage.getItem('kopi_ranting_cart') || '{}');
                } catch (e) {
                    return {};
                }
            }

            function saveCart(cart) {
                try {
                    localStorage.setItem('kopi_ranting_cart', JSON.stringify(cart));
                } catch (e) {}
            }

            function totalQty() {
                return Object.values(getCart()).reduce(function(s, i) {
                    return s + i.qty;
                }, 0);
            }

            function totalPrice() {
                return Object.values(getCart()).reduce(function(s, i) {
                    return s + i.price * i.qty;
                }, 0);
            }

            function updateBadges() {
                var qty = totalQty();
                document.querySelectorAll('.cart-badge-count').forEach(function(el) {
                    el.textContent = qty > 9 ? '9+' : qty;
                    if (qty > 0) el.classList.remove('hidden');
                    else el.classList.add('hidden');
                });

                // Show/hide global FAB
                // Sembunyikan FAB di halaman menu & promo karena sudah punya sticky bar sendiri
                var fab = document.getElementById('global-fab');
                if (fab) {
                    var isMenuOrPromo = currentPage === 'menu' || currentPage === 'promo';
                    fab.style.display = (qty > 0 && !isMenuOrPromo) ? 'block' : 'none';
                }
            }

            function renderItems() {
                var cart = getCart();
                var items = Object.entries(cart);
                var qty = totalQty();
                var total = totalPrice();
                var itemsEl = document.getElementById('gc-items');
                var emptyEl = document.getElementById('gc-empty');
                var footerEl = document.getElementById('gc-footer');
                var clearBtn = document.getElementById('gc-clear-btn');
                var countEl = document.getElementById('gc-count');
                var totalEl = document.getElementById('gc-total');

                if (countEl) countEl.textContent = qty;
                if (totalEl) totalEl.textContent = fmt(total);

                if (items.length === 0) {
                    if (itemsEl) itemsEl.classList.add('hidden');
                    if (emptyEl) {
                        emptyEl.classList.remove('hidden');
                        emptyEl.classList.add('flex');
                    }
                    if (footerEl) footerEl.classList.add('hidden');
                    if (clearBtn) clearBtn.classList.add('hidden');
                } else {
                    if (itemsEl) itemsEl.classList.remove('hidden');
                    if (emptyEl) {
                        emptyEl.classList.add('hidden');
                        emptyEl.classList.remove('flex');
                    }
                    if (footerEl) footerEl.classList.remove('hidden');
                    if (clearBtn) clearBtn.classList.remove('hidden');

                    if (itemsEl) {
                        itemsEl.innerHTML = items.map(function(entry) {
                            var key = entry[0];
                            var item = entry[1];
                            return '<div class="flex items-center gap-3 p-3 bg-[#FAF6F1] rounded-2xl border border-[#F0E9DF] mb-3">' +
                                '<span class="text-2xl flex-shrink-0">' + (item.emoji || '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h1a4 4 0 010 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8zm5-4h.01M11 4h.01"/></svg>') + '</span>' +
                                '<div class="flex-1 min-w-0">' +
                                '<p class="text-sm font-semibold text-[#0D0D0D] truncate">' + item.name +
                                '</p>' +
                                '<p class="text-xs text-[#E8591A] font-bold">' + fmt(item.price) + '</p>' +
                                '</div>' +
                                '<div class="flex items-center gap-2 flex-shrink-0">' +
                                '<button onclick="GlobalCart.changeQty(\'' + key + '\', -1)" ' +
                                'class="w-7 h-7 bg-white rounded-lg border border-gray-200 flex items-center justify-center ' +
                                'font-bold text-gray-600 hover:bg-red-50 hover:text-red-500 transition-colors text-base">−</button>' +
                                '<span class="w-6 text-center font-bold text-sm">' + item.qty + '</span>' +
                                '<button onclick="GlobalCart.changeQty(\'' + key + '\', 1)" ' +
                                'class="w-7 h-7 bg-[#E8591A] rounded-lg flex items-center justify-center ' +
                                'font-bold text-white hover:bg-[#C44A10] transition-colors text-base">+</button>' +
                                '</div>' +
                                '</div>';
                        }).join('');
                    }
                }
            }

            function open() {
                // Kalau di halaman menu, pakai modal cart menu
                if (currentPage === 'menu' && typeof openMenuCartModal === 'function') {
                    openMenuCartModal();
                    return;
                }
                // Kalau di halaman promo, pakai modal cart promo
                if (currentPage === 'promo' && typeof openPromoCartModal === 'function') {
                    openPromoCartModal();
                    return;
                }

                // Halaman lain: pakai global cart drawer
                renderItems();
                var overlay = document.getElementById('global-cart-overlay');
                var drawer = document.getElementById('global-cart-drawer');
                if (overlay) overlay.classList.remove('hidden');
                requestAnimationFrame(function() {
                    requestAnimationFrame(function() {
                        if (drawer) drawer.style.transform = 'translateX(0)';
                    });
                });
                document.body.style.overflow = 'hidden';
            }

            function close() {
                var overlay = document.getElementById('global-cart-overlay');
                var drawer = document.getElementById('global-cart-drawer');
                if (drawer) drawer.style.transform = 'translateX(100%)';
                setTimeout(function() {
                    if (overlay) overlay.classList.add('hidden');
                    document.body.style.overflow = '';
                }, 350);
            }

            function changeQty(key, delta) {
                var cart = getCart();
                if (!cart[key]) return;
                cart[key].qty += delta;
                if (cart[key].qty <= 0) delete cart[key];
                saveCart(cart);
                updateBadges();
                renderItems();

                // Sync ke KR cart kalau di halaman menu
                if (currentPage === 'menu' && typeof KR !== 'undefined') {
                    // Trigger update UI di menu
                    window.dispatchEvent(new Event('cart-updated'));
                }
            }

            function clear() {
                if (!confirm('Hapus semua item dari keranjang?')) return;
                localStorage.removeItem('kopi_ranting_cart');
                updateBadges();
                renderItems();

                // Sync ke halaman menu & promo
                if (currentPage === 'menu' && typeof KR !== 'undefined') {
                    KR.clearCart();
                }
                if (currentPage === 'promo') {
                    if (typeof promoCart !== 'undefined') promoCart = {};
                    if (typeof updatePromoCartUI === 'function') updatePromoCartUI();
                }
            }

            function checkout() {
                // Kalau di halaman menu, buka WA modal menu
                if (currentPage === 'menu' && typeof KR !== 'undefined') {
                    close();
                    KR.openWaModal();
                    return;
                }
                // Kalau di halaman promo, buka WA modal promo
                if (currentPage === 'promo' && typeof openPromoWaModal === 'function') {
                    close();
                    openPromoWaModal();
                    return;
                }
                // Halaman lain: redirect ke menu dengan cart
                window.location.href = menuUrl;
            }

            // Listen perubahan localStorage dari halaman lain
            window.addEventListener('storage', function(e) {
                if (e.key === 'kopi_ranting_cart') {
                    updateBadges();
                    // Re-render kalau drawer sedang terbuka
                    var overlay = document.getElementById('global-cart-overlay');
                    if (overlay && !overlay.classList.contains('hidden')) {
                        renderItems();
                    }
                }
            });

            // Init saat DOM ready
            document.addEventListener('DOMContentLoaded', function() {
                updateBadges();
            });

            return {
                open,
                close,
                changeQty,
                clear,
                checkout,
                updateBadges,
                getCart,
                saveCart
            };
        })();
    </script>
    </script>
    @stack('scripts')

<script>
// Fix horizontal scroll on mobile - runs immediately and after AOS
(function() {
    function fixOverflow() {
        document.documentElement.style.overflowX = 'hidden';
        document.body.style.overflowX = 'hidden';
        document.body.style.maxWidth = '100%';
        document.documentElement.style.maxWidth = '100%';
    }
    fixOverflow();
    document.addEventListener('DOMContentLoaded', fixOverflow);
    window.addEventListener('load', fixOverflow);
    // Also fix after AOS animations complete
    window.addEventListener('load', function() {
        setTimeout(fixOverflow, 500);
        setTimeout(fixOverflow, 1000);
    });
})();
</script>
</body>

</html>