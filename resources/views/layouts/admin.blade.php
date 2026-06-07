{{-- FILE: resources/views/layouts/admin.blade.php --}}
{{-- GANTI SELURUH ISI FILE INI --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="/images/logo.png" type="image/png">
    <title>@yield('title', 'Dashboard') — Admin Kopi Ranting</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            background: #F5F0EB;
            font-family: 'Poppins', sans-serif;
        }

        /* Sidebar */
        #admin-sidebar {
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            width: 240px;
        }

        .s-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.45);
            transition: all 0.2s;
            text-decoration: none;
            white-space: nowrap;
        }

        .s-link:hover {
            background: rgba(255, 255, 255, 0.07);
            color: rgba(255, 255, 255, 0.9);
        }

        .s-link.active {
            background: #E8591A;
            color: #fff;
            box-shadow: 0 4px 12px rgba(232, 89, 26, 0.35);
        }

        .s-link svg {
            opacity: 0.5;
            flex-shrink: 0;
        }

        .s-link:hover svg,
        .s-link.active svg {
            opacity: 1;
        }

        .s-group-label {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            color: rgba(255, 255, 255, 0.2);
            padding: 0 14px;
            margin-top: 12px;
            margin-bottom: 4px;
        }

        /* Content area */
        .admin-main {
            margin-left: 240px;
        }

        @media (max-width: 1023px) {
            .admin-main {
                margin-left: 0;
            }

            #admin-sidebar {
                transform: translateX(-100%);
            }

            #admin-sidebar.open {
                transform: translateX(0);
            }
        }

        /* Cards */
        .acard {
            background: white;
            border-radius: 18px;
            border: 1px solid #F0E9DF;
            padding: 20px;
        }

        /* Table */
        .atable th {
            padding: 11px 16px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #9CA3AF;
            background: #FAF6F1;
            border-bottom: 1px solid #F0E9DF;
            white-space: nowrap;
        }

        .atable td {
            padding: 12px 16px;
            font-size: 13px;
            border-bottom: 1px solid #FAF6F1;
            vertical-align: middle;
        }

        .atable tr:last-child td {
            border-bottom: none;
        }

        .atable tbody tr:hover td {
            background: #FAF6F1;
        }

        /* Scrollbar sidebar */
        #sidebar-scroll::-webkit-scrollbar {
            width: 2px;
        }

        #sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 99px;
        }
    </style>
</head>

<body class="antialiased">

    <div class="flex min-h-screen">

        {{-- ════ SIDEBAR ════ --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex flex-col bg-[#0D0D0D]">

            {{-- Brand --}}
            <div class="flex items-center gap-2.5 px-4 py-4 border-b border-white/5 flex-shrink-0">
                <div class="w-10 h-10 flex-shrink-0">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo Kopi Ranting"
                        class="w-full h-full object-cover rounded-xl shadow-lg shadow-[#E8591A]/30">
                </div>
                <div class="min-w-0">
                    <p class="text-white font-bold text-sm leading-none truncate">Kopi Ranting</p>
                    <p class="text-white/25 text-[10px] mt-0.5">Admin Panel</p>
                </div>
                {{-- Close btn mobile --}}
                <button onclick="closeSidebar()"
                    class="lg:hidden ml-auto w-7 h-7 rounded-lg bg-white/10 flex items-center justify-center text-white/50 hover:text-white flex-shrink-0">
                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            {{-- User --}}
            <div class="flex items-center gap-2.5 px-4 py-3 border-b border-white/5 flex-shrink-0">
                <div
                    class="w-8 h-8 rounded-xl bg-[#E8591A]/15 border border-[#E8591A]/20
                        flex items-center justify-center flex-shrink-0">
                    <span class="text-[#E8591A] font-black text-sm">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                </div>
                <div class="min-w-0">
                    <p class="text-white text-xs font-semibold truncate">{{ auth()->user()->name }}</p>
                    <p class="text-white/25 text-[10px] truncate">Administrator</p>
                </div>
            </div>

            {{-- Nav --}}
            <nav id="sidebar-scroll" class="flex-1 px-3 py-3 space-y-0.5 overflow-y-auto">

                {{-- Main --}}
                <div class="s-group-label">Main</div>

                <a href="{{ route('admin.dashboard') }}"
                    class="s-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="s-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    Kategori
                </a>

                <a href="{{ route('admin.products.index') }}"
                    class="s-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                    Produk
                    @php $prodCount = \App\Models\Product::where('is_active',true)->count(); @endphp
                    <span class="ml-auto text-[10px] bg-white/10 text-white/50 px-2 py-0.5 rounded-full">
                        {{ $prodCount }}
                    </span>
                </a>

                <a href="{{ route('admin.orders.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}
                        flex items-center gap-3 px-4 py-3 rounded-xl text-white/70 text-sm font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Pesanan
                    @php $pendingCount = \App\Models\Order::where('status','pending')->count(); @endphp
                    @if ($pendingCount > 0)
                        <span class="ml-auto bg-[#E8591A] text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                            {{ $pendingCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.promos.index') }}"
                    class="s-link {{ request()->routeIs('admin.promos.*') ? 'active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
                    </svg>
                    Promo
                </a>

                <a href="{{ route('admin.galleries.index') }}"
                    class="s-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Galeri
                </a>

                {{-- Settings --}}
                <div class="s-group-label">Pengaturan</div>

                <a href="{{ route('admin.settings.index') }}"
                    class="s-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Pengaturan
                </a>

                {{-- • FOOTER MANAGER • --}}
                <a href="{{ route('admin.footer.index') }}"
                    class="s-link {{ request()->routeIs('admin.footer.*') ? 'active' : '' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h7" />
                    </svg>
                    Kelola Footer
        
                </a>
                <a href="{{ route('admin.content.index') }}"
                    class="sidebar-link {{ request()->routeIs('admin.content.*') ? 'active' : '' }} flex items-center gap-3 px-4 py-3 rounded-xl text-white/70 text-sm font-medium">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Kelola Konten
                </a>

            </nav>

            {{-- Bottom --}}
            <div class="px-3 py-3 border-t border-white/5 space-y-0.5 flex-shrink-0">
                <a href="{{ route('home') }}" target="_blank" class="s-link">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    Lihat Website
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="s-link w-full text-left hover:!bg-red-900/20 hover:!text-red-400">
                        <svg width="16" height="16" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Overlay mobile --}}
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/60 z-40 lg:hidden hidden" onclick="closeSidebar()">
        </div>

        {{-- ════ MAIN ════ --}}
        <div class="admin-main flex-1 flex flex-col min-h-screen min-w-0">

            {{-- Header --}}
            <header
                class="sticky top-0 z-30 bg-white/90 backdrop-blur-md border-b border-[#F0E9DF] px-4 sm:px-6 py-3.5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <button onclick="openSidebar()"
                            class="lg:hidden w-9 h-9 rounded-xl bg-gray-100 hover:bg-gray-200
                                   flex items-center justify-center text-gray-600 transition-colors">
                            <svg width="18" height="18" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div>
                            <h1 class="font-bold text-[#0D0D0D] text-base sm:text-lg leading-tight">
                                @yield('title', 'Dashboard')
                            </h1>
                            <p class="text-gray-400 text-xs mt-0.5 hidden sm:block">
                                @yield('subtitle', '')
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <span class="hidden sm:block text-xs text-gray-400" id="admin-realtime-clock">
                            {{ now()->translatedFormat('d M Y') }}
                        </span>
                        <div
                            class="w-8 h-8 rounded-xl bg-[#E8591A] flex items-center justify-center
                                font-black text-white text-sm shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 p-4 sm:p-6">

                {{-- Flash success --}}
                @if (session('success'))
                    <div id="flash-ok"
                        class="mb-5 flex items-center gap-3 bg-green-50 border border-green-200
                        text-green-800 px-4 py-3 rounded-2xl text-sm font-medium">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            class="text-green-500 flex-shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="flex-1">{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()"
                            class="text-green-400 hover:text-green-600 flex-shrink-0">
                            <svg width="14" height="14" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                @endif

                {{-- Flash error --}}
                @if (session('error'))
                    <div
                        class="mb-5 flex items-center gap-3 bg-red-50 border border-red-200
                        text-red-800 px-4 py-3 rounded-2xl text-sm font-medium">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            class="text-red-500 flex-shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Validation errors --}}
                @if ($errors->any())
                    <div class="mb-5 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-2xl text-sm">
                        <p class="font-bold mb-1">Mohon periksa kembali:</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function openSidebar() {
            document.getElementById('admin-sidebar').classList.add('open');
            document.getElementById('sidebar-overlay').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeSidebar() {
            document.getElementById('admin-sidebar').classList.remove('open');
            document.getElementById('sidebar-overlay').classList.add('hidden');
            document.body.style.overflow = '';
        }
        // Auto-hide flash after 4 seconds
        setTimeout(function() {
            var el = document.getElementById('flash-ok');
            if (el) el.style.display = 'none';
        }, 4000);
    </script>

    
<script>
(function() {
    var MONTHS_ID = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agt','Sep','Okt','Nov','Des'];
    function updateClock() {
        var now = new Date();
        var d   = now.getDate();
        var m   = MONTHS_ID[now.getMonth()];
        var y   = now.getFullYear();
        var hh  = String(now.getHours()).padStart(2,'0');
        var mm  = String(now.getMinutes()).padStart(2,'0');
        var el  = document.getElementById('admin-realtime-clock');
        if (el) el.textContent = d + ' ' + m + ' ' + y + ' ' + hh + ':' + mm;
    }
    updateClock();
    setInterval(updateClock, 60000);
})();
</script>
@stack('scripts')
</body>

</html>
