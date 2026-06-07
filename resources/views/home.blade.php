{{-- FILE: resources/views/home.blade.php --}}
@extends('layouts.app')
@section('title', 'Home')
@section('meta_desc', 'Kopi Ranting — Kopi premium dengan suasana cozy. Pesan sekarang via WhatsApp.')

@section('content')

{{-- ══════════════════════════════════════
     HERO — FULL SCREEN
══════════════════════════════════════ --}}
<section class="relative min-h-screen flex items-center justify-center overflow-hidden bg-[#0D0D0D]" style="max-width:100vw;">

    {{-- Background image --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero.jpg') }}"
            alt="Kopi Ranting"
            class="w-full h-full object-cover scale-105"
            style="animation: heroZoom 20s ease-in-out infinite alternate;">
    </div>

    {{-- Overlays --}}
    <div class="absolute inset-0 z-10 bg-gradient-to-b from-black/70 via-black/50 to-black/80"></div>
    <div class="absolute inset-0 z-10 bg-gradient-to-r from-black/60 via-transparent to-transparent"></div>

    {{-- Deco circles --}}
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-[#E8591A]/10 rounded-full blur-3xl z-10 pointer-events-none" style="transform:translate(25%,25%)"></div>
    <div class="absolute top-0 left-0 w-72 h-72 bg-[#E8591A]/5 rounded-full blur-3xl z-10 pointer-events-none" style="transform:translate(-25%,-25%)"></div>

    {{-- Content --}}
    <div class="relative z-20 max-w-7xl mx-auto px-6 sm:px-8 lg:px-12 w-full py-32">
        <div class="max-w-3xl">

            <div class="flex items-center gap-3 mb-6"
                 style="opacity:0; animation: fadeUp 0.7s ease 0.2s forwards;">
                <div class="h-px w-10 bg-[#E8591A]"></div>
                <span class="text-[#E8591A] text-xs font-semibold uppercase tracking-[0.3em]">{{ \App\Models\Setting::get('home_tagline', 'Sejak 2025 · Bangsri') }}</span>
            </div>

            <h1 class="font-bold text-white leading-none mb-6"
                style="font-family:'Cormorant Garamond',serif; opacity:0; animation: fadeUp 0.8s ease 0.4s forwards;">
                <span class="block text-6xl sm:text-7xl lg:text-9xl">Kopi</span>
                <span class="block text-6xl sm:text-7xl lg:text-9xl italic" style="color:#E8591A;">Ranting</span>
            </h1>

            <p class="text-white/60 text-base sm:text-lg font-light leading-relaxed max-w-lg mb-4"
               style="opacity:0; animation: fadeUp 0.8s ease 0.6s forwards;">
                {{ \App\Models\Setting::get('home_hero_subtitle', 'Nikmati setiap tegukan kopi terbaik dengan suasana yang hangat dan nyaman.') }}
            </p>

            {{-- Stars --}}
            <div class="flex items-center gap-2 mb-10"
                 style="opacity:0; animation: fadeUp 0.8s ease 0.7s forwards;">
                <div class="flex gap-0.5">
                    @for($i = 0; $i < 5; $i++)
                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    @endfor
                </div>
                <span class="text-white/40 text-xs">4.6 · 100+ ulasan pelanggan</span>
            </div>

            {{-- CTA --}}
            <div class="flex flex-wrap gap-4"
                 style="opacity:0; animation: fadeUp 0.8s ease 0.85s forwards;">
                <a href="{{ route('menu') }}" class="btn-primary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M18 8h1a4 4 0 010 8h-1M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/>
                    </svg>
                    Lihat Menu
                </a>
                <a href="{{ route('about') }}" class="btn-ghost">
                    Tentang Kami
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <a href="#stats"
       class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex flex-col items-center gap-2
              text-white/30 hover:text-white/60 transition-colors duration-300"
       style="opacity:0; animation: fadeUp 1s ease 1.2s forwards;">
        <span class="text-[10px] tracking-[0.3em] uppercase">Scroll</span>
        <div class="w-px h-10 bg-gradient-to-b from-white/40 to-transparent"></div>
        <svg class="w-4 h-4 animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
        </svg>
    </a>
</section>

{{-- ══════════════════════════════════════
     STATS BAR
══════════════════════════════════════ --}}
<section id="stats" class="bg-[#0D0D0D] py-16 border-y border-white/5">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
           @php
            $homeStats = [
                ['num' => \App\Models\Setting::get('home_stat_1_num','500+'), 'label' => \App\Models\Setting::get('home_stat_1_label','Pelanggan Puas')],
                ['num' => \App\Models\Setting::get('home_stat_2_num','30+'),  'label' => \App\Models\Setting::get('home_stat_2_label','Varian Menu')],
                ['num' => \App\Models\Setting::get('home_stat_3_num','4.9'),  'label' => \App\Models\Setting::get('home_stat_3_label','Rating Google')],
                ['num' => \App\Models\Setting::get('home_stat_4_num','2+'),   'label' => \App\Models\Setting::get('home_stat_4_label','Tahun Beroperasi')],
            ];
            @endphp
            @foreach($homeStats as $i => $s)
            <div data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <p class="font-bold text-4xl sm:text-5xl text-white mb-2"
                   style="font-family:'Cormorant Garamond',serif;">{{ $s['num'] }}</p>
                <p class="text-white/30 text-xs uppercase tracking-wider">{{ $s['label'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════
     KEUNGGULAN
══════════════════════════════════════ --}}
<section class="py-28 bg-[#FAF6F1] relative overflow-hidden" style="max-width:100%;">
    <div class="absolute top-0 right-0 w-72 h-72 bg-[#E8591A]/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

        <div class="mb-16" data-aos="fade-right">
            <span class="section-label mb-4 block">Mengapa Kopi Ranting</span>
            <h2 class="section-title max-w-xl">
                Lebih dari Sekedar<br>
                <em class="not-italic text-gradient">Secangkir Kopi</em>
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['num'=>'01','icon'=>'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z','title'=>'Biji Kopi Premium','desc'=>'Biji kopi pilihan dari petani terbaik Nusantara, diseleksi dengan standar kualitas tertinggi.','tag'=>'Single Origin'],
                ['num'=>'02','icon'=>'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z','title'=>'Barista Berpengalaman','desc'=>'Tim barista terlatih profesional, berdedikasi menghadirkan kopi terbaik untuk setiap pelanggan.','tag'=>'Expert Team'],
                ['num'=>'03','icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6','title'=>'Suasana Cozy & Nyaman','desc'=>'Desain hangat dan nyaman, tempat sempurna untuk bersantai, bekerja, atau berkumpul.','tag'=>'Free WiFi'],
            ] as $i => $f)
            <div class="feature-card group" data-aos="fade-up" data-aos-delay="{{ $i * 120 }}">
                <span class="font-bold text-6xl text-[#F0E9DF] leading-none block mb-6 select-none"
                      style="font-family:'Cormorant Garamond',serif;">{{ $f['num'] }}</span>
                <div class="w-12 h-12 bg-[#E8591A]/10 rounded-2xl flex items-center justify-center mb-5">
                    <svg class="w-6 h-6 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $f['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="font-bold text-2xl text-[#0D0D0D] mb-3" style="font-family:'Cormorant Garamond',serif;">{{ $f['title'] }}</h3>
                <p class="text-[#6B6B6B] text-sm leading-relaxed mb-5">{{ $f['desc'] }}</p>
                <span class="inline-block text-xs font-semibold text-[#E8591A] bg-[#E8591A]/10 px-3 py-1.5 rounded-full">{{ $f['tag'] }}</span>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════
     MENU FAVORIT
══════════════════════════════════════ --}}
<section class="py-28 bg-white">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

        <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6">
            <div data-aos="fade-right">
                <span class="section-label mb-4 block">Menu Pilihan</span>
                <h2 class="section-title">Menu <em class="not-italic text-gradient">Favorit</em> Kami</h2>
            </div>
            <div data-aos="fade-left">
                <a href="{{ route('menu') }}" class="btn-outline-dark">
                    Lihat Semua Menu
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @forelse($featured as $i => $product)
            <div class="group relative rounded-3xl cursor-pointer bg-[#FAF6F1]"
                 style="border-radius:1.5rem; overflow:hidden;"
                 data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">

                <div class="relative" style="aspect-ratio:3/4; overflow:hidden;">
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>

                    @if($product->is_featured)
                    <div class="absolute top-4 left-4">
                        <span class="inline-flex items-center gap-1 text-[10px] font-bold uppercase bg-[#E8591A] text-white px-2.5 py-1.5 rounded-full"><svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg> Favorit</span>
                    </div>
                    @endif

                    <div class="absolute bottom-0 left-0 right-0 p-5">
                        <h3 class="font-bold text-white text-xl leading-tight mb-1"
                            style="font-family:'Cormorant Garamond',serif;">{{ $product->name }}</h3>
                        <div class="flex items-center justify-between mt-3">
                            <p class="text-[#E8591A] font-bold text-lg">{{ $product->formatted_price }}</p>
                        </div>
                        <a href="{{ route('menu') }}"
                           class="mt-3 flex items-center justify-center gap-2 w-full
                                  bg-white/10 hover:bg-[#E8591A] backdrop-blur-sm
                                  text-white text-xs font-semibold
                                  py-2.5 rounded-xl
                                  translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100
                                  transition-all duration-300 border border-white/20">
                            Pesan Sekarang
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-4 py-16 text-center text-[#6B6B6B]">
                <p class="text-4xl mb-3"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h1a4 4 0 010 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8zm5-4h.01M11 4h.01"/></svg></p>
                <p>Belum ada menu unggulan.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════
     ATMOSPHERE
══════════════════════════════════════ --}}
<section class="py-28 bg-[#0D0D0D] relative overflow-hidden" style="max-width:100%;">
    <div class="absolute inset-0 opacity-5" style="background-image:url('data:image/svg+xml,%3Csvg viewBox=%220 0 256 256%22 xmlns=%22http://www.w3.org/2000/svg%22%3E%3Cfilter id=%22noise%22%3E%3CfeTurbulence type=%22fractalNoise%22 baseFrequency=%220.9%22 numOctaves=%224%22/%3E%3C/filter%3E%3Crect width=%22100%25%22 height=%22100%25%22 filter=%22url(%23noise)%22/%3E%3C/svg%3E');"></div>

    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <div data-aos="fade-right">
                <span class="section-label mb-6 block" style="color:#E8591A;">Pengalaman Kami</span>
                <h2 class="font-bold text-5xl sm:text-6xl text-white leading-tight mb-8"
                    style="font-family:'Cormorant Garamond',serif;">
                    Setiap Tegukan<br>
                    <em class="not-italic text-[#E8591A]">Adalah Cerita</em>
                </h2>
                <p class="text-white/40 leading-relaxed mb-6">
                    Di Kopi Ranting, kami percaya bahwa kopi bukan sekadar minuman — ia adalah pengalaman. Dari seleksi biji hingga sajian akhir, setiap langkah dilakukan dengan penuh dedikasi.
                </p>
                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('about') }}" class="btn-primary">Cerita Kami</a>
                    <a href="{{ route('contact') }}"
                       class="inline-flex items-center gap-2 text-sm font-medium text-white/50 hover:text-white transition-colors duration-300">
                        Hubungi Kami
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4" data-aos="fade-left" data-aos-delay="150">
                <div class="row-span-2 rounded-3xl overflow-hidden bg-[#1A1A1A]" style="min-height:320px;">
                    <img src="{{ asset('images/interior.jpg') }}"
                        alt="Interior" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
                <div class="rounded-3xl overflow-hidden bg-[#1A1A1A] aspect-square">
                    <img src="{{ asset('images/biji-kopi.jpg') }}"
                        alt="Kopi" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
                <div class="rounded-3xl overflow-hidden bg-[#1A1A1A] aspect-square relative">
                    <img src="{{ asset('images/latte.jpg') }}"
                         alt="Latte" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 flex items-end p-4">
                        <div class="bg-black/60 backdrop-blur-sm rounded-2xl px-4 py-3 w-full">
                            <p class="text-white text-xs font-semibold">Latte Art <svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg></p>
                            <p class="text-white/40 text-[10px]">Handcrafted</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════
     CTA FINAL
══════════════════════════════════════ --}}
<section class="relative py-32 overflow-hidden bg-[#0D0D0D]">
    <div class="absolute inset-0">
        <img src="{{ asset('images/footer-bg.jpg') }}"
            alt="Background" class="w-full h-full object-cover opacity-15">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#0D0D0D] via-[#0D0D0D]/80 to-[#0D0D0D]/60"></div>
    <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-[#E8591A]/20 rounded-full blur-3xl opacity-50"></div>

    <div class="relative z-10 max-w-3xl mx-auto px-6 text-center">
        <span class="section-label justify-center mb-6 block" style="color:#E8591A;">Siap Memesan?</span>
        <h2 class="font-bold text-5xl sm:text-6xl text-white leading-tight mb-6"
            style="font-family:'Cormorant Garamond',serif;">
            Nikmati Kopi Terbaik<br>
            <em class="not-italic text-gradient">Sekarang Juga</em>
        </h2>
        <p class="text-white/40 mb-10 leading-relaxed">
            Pesan via WhatsApp — diantar ke rumah atau ambil di toko.<br>
            Tim kami siap melayani dengan sepenuh hati.
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="https://wa.me/6281234567890?text=Halo%20Kopi%20Ranting!%20Saya%20ingin%20memesan."
               target="_blank"
               class="btn-primary text-base px-10 py-4">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                </svg>
                Pesan via WhatsApp
            </a>
            <a href="{{ route('menu') }}" class="btn-ghost text-base px-10 py-4">Lihat Menu Lengkap</a>
        </div>
    </div>
</section>

{{-- ══════════════════════════════════════
     PETA LOKASI
══════════════════════════════════════ --}}
<section class="py-28 bg-[#0D0D0D]">
    <div class="max-w-7xl mx-auto px-6 sm:px-8 lg:px-12">

        {{-- Heading --}}
        <div class="text-center mb-12">
            <span class="text-[#E8591A] text-sm font-semibold uppercase tracking-[0.3em]">
                Lokasi Kami
            </span>

            <h2 class="mt-4 text-5xl md:text-6xl font-bold text-white"
                style="font-family:'Cormorant Garamond',serif;">
                Temukan
                <span class="text-[#E8591A]">Kopi Ranting</span>
            </h2>

            <p class="mt-5 text-white/50 text-lg">
                {{ \App\Models\Setting::get('address', 'Krasak, Kec. Bangsri, Kab. Jepara, Jawa Tengah 59453') }}
            </p>

            <div class="mt-8 mb-12">
    <a href="https://maps.google.com/?q=Kopi+Ranting+Bangsri"
       target="_blank"
       class="inline-flex items-center gap-3 bg-[#E8591A] hover:bg-[#ff6b2c]
              text-white font-semibold px-8 py-4 rounded-2xl
              transition-all duration-300 shadow-lg hover:scale-105">
        Buka Google Maps
    </a>
</div>
        </div>

        {{-- Card Maps --}}

            @php
    $mapsEmbed = \App\Models\Setting::get('maps_embed');
@endphp

<div class="location-map mt-16 overflow-hidden rounded-[32px] border border-white/10 shadow-2xl">
    @if($mapsEmbed)
        {!! $mapsEmbed !!}
    @else
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18..."
            width="100%"
            height="550"
            style="border:0;"
            allowfullscreen=""
            loading="lazy">
        </iframe>
    @endif
</div>

    </div>
</section>
<style>
    .location-map iframe{
        width:100% !important;
        height:550px !important;
        border:0 !important;
    }
</style>

@endsection