{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/about.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title', 'About')

@section('content')

<section class="relative min-h-[70vh] bg-[#0D0D0D] flex items-end overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ asset('images/about.jpg') }}"
            alt="Kopi Ranting" alt="Tentang" class="w-full h-full object-cover opacity-30">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-[#0D0D0D] via-[#0D0D0D]/30 to-transparent"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 pb-16 w-full">
        <div class="max-w-2xl">
            <span class="text-[#E8591A] text-xs font-bold uppercase tracking-[0.25em] mb-3 block">— Cerita Kami</span>
            <h1 class="font-bold text-6xl text-white leading-none mb-5"
                style="font-family:'Cormorant Garamond',serif;">
                Tentang<br><em class="not-italic text-[#E8591A]">Kopi Ranting</em>
            </h1>
            <p class="text-white/50 leading-relaxed max-w-xl">
                Sebuah tempat yang lahir dari mimpi sederhana.
            </p>
        </div>
    </div>
</section>

<section class="py-24 bg-[#FAF6F1]">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div data-aos="fade-right">
                <span class="section-label mb-5 block">Kisah Kami</span>
                <h2 class="section-title mb-6">
                    Lahir dari Sebuah<br><em class="not-italic text-gradient">Mimpi</em>
                </h2>
                <div class="space-y-4 text-[#6B6B6B] leading-relaxed">
                    <p>{!! \App\Models\Setting::get('about_story_1', 'Kopi Ranting berdiri sejak tahun <strong>2023</strong> dengan satu visi: menghadirkan kopi berkualitas tinggi dengan suasana hangat dan nyaman untuk semua orang.') !!}</p>
                    <p>{{ \App\Models\Setting::get('about_story_2', 'Berawal dari sebuah ruko kecil di Bengkulu, kami memulai perjalanan dengan semangat, biji kopi pilihan, dan tim barista yang berdedikasi.') }}</p>
                    <p>{{ \App\Models\Setting::get('about_story_3', 'Hari ini, Kopi Ranting telah menjadi lebih dari sekadar cafe — kami adalah komunitas pecinta kopi.') }}</p>
                </div>
                <div class="grid grid-cols-3 gap-6 mt-10 pt-10 border-t border-[#F0E9DF]">
                    @php
                    $aboutStats = [
                        [\App\Models\Setting::get('about_stat_1_num','2023'), \App\Models\Setting::get('about_stat_1_label','Berdiri')],
                        [\App\Models\Setting::get('about_stat_2_num','500+'), \App\Models\Setting::get('about_stat_2_label','Pelanggan')],
                        [\App\Models\Setting::get('about_stat_3_num','30+'),  \App\Models\Setting::get('about_stat_3_label','Menu')],
                    ];
                    @endphp
                    @foreach($aboutStats as $s)
                    <div>
                        <p class="font-bold text-3xl text-[#E8591A]" style="font-family:'Cormorant Garamond',serif;">{{ $s[0] }}</p>
                        <p class="text-[#6B6B6B] text-xs uppercase tracking-wider mt-1">{{ $s[1] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4" data-aos="fade-left" data-aos-delay="150">
                <div class="rounded-3xl overflow-hidden row-span-2 bg-[#F0E9DF]" style="min-height:320px;">
                    <img src="{{ asset('images/interior.jpg') }}"
                         alt="Interior" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
                <div class="rounded-3xl overflow-hidden bg-[#F0E9DF] aspect-square">
                    <img src="{{ asset('images/biji-kopi.jpg') }}"
                         alt="Kopi" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
                <div class="rounded-3xl overflow-hidden bg-[#F0E9DF] aspect-square">
                    <img src="{{ asset('images/latte.jpg') }}"
                         alt="Latte" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-24 bg-white">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="text-center mb-14" data-aos="fade-up">
            <span class="section-label justify-center mb-4 block">Keunggulan</span>
            <h2 class="section-title">Mengapa Memilih Kami?</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @php
            $keunggulan = [
                ['<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>', \App\Models\Setting::get('about_keunggulan_1_title','Biji Kopi Premium'),  \App\Models\Setting::get('about_keunggulan_1_desc','Single origin pilihan petani terbaik Nusantara.')],
                ['<svg class="w-8 h-8 text-purple-600"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>', \App\Models\Setting::get('about_keunggulan_2_title','Barista Terlatih'),   \App\Models\Setting::get('about_keunggulan_2_desc','Tim profesional berpengalaman, racik kopi sempurna.')],
                ['<svg class="w-8 h-8"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>', \App\Models\Setting::get('about_keunggulan_3_title','Suasana Nyaman'),     \App\Models\Setting::get('about_keunggulan_3_desc','Desain cozy, WiFi kencang, cocok kerja & santai.')],
                ['<svg class="w-8 h-8 text-orange-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>', \App\Models\Setting::get('about_keunggulan_4_title','Antar ke Rumah'),     \App\Models\Setting::get('about_keunggulan_4_desc','Pengiriman cepat dengan ongkir terjangkau.')],
            ];
            @endphp
            @foreach($keunggulan as $i => $f)
            <div class="group bg-[#FAF6F1] rounded-3xl p-7 hover:bg-[#0D0D0D] transition-all duration-400 cursor-default"
                 data-aos="fade-up" data-aos-delay="{{ $i * 80 }}">
                <div class="text-4xl mb-5">{!! $f[0] !!}</div>
                <h3 class="font-bold text-xl text-[#0D0D0D] group-hover:text-white transition-colors duration-300 mb-3"
                    style="font-family:'Cormorant Garamond',serif;">{{ $f[1] }}</h3>
                <p class="text-[#6B6B6B] group-hover:text-white/50 text-sm leading-relaxed transition-colors duration-300">{{ $f[2] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection