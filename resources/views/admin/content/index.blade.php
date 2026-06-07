@extends('layouts.admin')
@section('title', 'Kelola Konten')
@section('subtitle', 'Edit teks dan konten halaman website')

@section('content')
<form action="{{ route('admin.content.update') }}" method="POST" enctype="multipart/form-data">
@csrf

{{-- Tab Navigation --}}
<div class="flex gap-2 flex-wrap mb-6">
    <button type="button" onclick="showTab('home')" id="tab-btn-home"
            class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold bg-[#E8591A] text-white shadow-lg shadow-[#E8591A]/20">
        <svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg> Home
    </button>
    <button type="button" onclick="showTab('about')" id="tab-btn-about"
            class="tab-btn px-5 py-2.5 rounded-xl text-sm font-semibold bg-white text-gray-500 border border-gray-200">
        <svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> About
    </button>
</div>

{{-- ── HOME TAB ── --}}
<div id="tab-home" class="tab-panel space-y-5">

    <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">
                    Gambar Hero Background
                </label>
                @php $heroImg = file_exists(public_path('images/hero.jpg')) ? asset('images/hero.jpg') : null; @endphp
                @if($heroImg)
                <div class="mb-3 relative rounded-2xl overflow-hidden" style="height:120px;">
                    <img src="{{ $heroImg }}?v={{ time() }}" alt="Hero"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black/30 flex items-center justify-center">
                        <span class="text-white text-xs font-semibold bg-black/50 px-3 py-1 rounded-full">
                            Gambar Hero Saat Ini
                        </span>
                    </div>
                </div>
                @endif
                <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center
                            hover:border-[#E8591A] transition-colors cursor-pointer"
                     onclick="document.getElementById('hero-img-input').click()">
                    <div id="hero-preview" class="hidden mb-2">
                        <img id="hero-preview-img" src="" alt=""
                             class="w-full h-32 object-cover rounded-xl">
                    </div>
                    <div id="hero-upload-placeholder">
                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-xs text-gray-400">Klik untuk upload gambar hero baru</p>
                        <p class="text-[10px] text-gray-300 mt-1">JPG, PNG, WebP — Rekomendasi: 1920x1080px</p>
                    </div>
                    <input type="file" id="hero-img-input" name="hero_image"
                           accept="image/*" class="hidden"
                           onchange="previewHeroImg(this)">
                </div>
            </div>

    {{-- Hero --}}
    <div class="acard">
        <div class="flex items-center gap-2.5 mb-5">
            <span class="text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></span>
            <div>
                <h3 class="font-bold text-[#0D0D0D] text-sm">Hero Section</h3>
                <p class="text-gray-400 text-xs">Teks utama di halaman home</p>
            </div>
        </div>
        <div class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                    Tagline (contoh: Sejak 2025 · Bangsri)
                </label>
                <input type="text" name="home_tagline"
                       value="{{ \App\Models\Setting::get('home_tagline', 'Sejak 2025 · Bangsri') }}"
                       class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A]">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                    Subtitle Hero
                </label>
                <textarea name="home_hero_subtitle" rows="2"
                          class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none
                                 focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A]">{{ \App\Models\Setting::get('home_hero_subtitle', 'Nikmati setiap tegukan kopi terbaik dengan suasana yang hangat dan nyaman.') }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                    Teks Tombol CTA
                </label>
                <input type="text" name="home_cta_text"
                       value="{{ \App\Models\Setting::get('home_cta_text', 'Pesan via WhatsApp') }}"
                       class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                              focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A]">
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="acard">
        <div class="flex items-center gap-2.5 mb-5">
            <span class="text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></span>
            <div>
                <h3 class="font-bold text-[#0D0D0D] text-sm">Stats Bar</h3>
                <p class="text-gray-400 text-xs">Angka statistik di bawah hero</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach([
                ['1', '500+', 'Pelanggan Puas'],
                ['2', '30+',  'Varian Menu'],
                ['3', '4.9',  'Rating Google'],
                ['4', '2+',   'Tahun Beroperasi'],
            ] as $s)
            <div class="bg-[#FAF6F1] rounded-2xl p-4 border border-[#F0E9DF]">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Stat {{ $s[0] }}</p>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Angka</label>
                        <input type="text" name="home_stat_{{ $s[0] }}_num"
                               value="{{ \App\Models\Setting::get('home_stat_'.$s[0].'_num', $s[1]) }}"
                               class="w-full border-2 border-gray-200 rounded-xl px-3 py-2 text-sm
                                      focus:outline-none focus:border-[#E8591A]">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Label</label>
                        <input type="text" name="home_stat_{{ $s[0] }}_label"
                               value="{{ \App\Models\Setting::get('home_stat_'.$s[0].'_label', $s[2]) }}"
                               class="w-full border-2 border-gray-200 rounded-xl px-3 py-2 text-sm
                                      focus:outline-none focus:border-[#E8591A]">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

{{-- ── ABOUT TAB ── --}}
<div id="tab-about" class="tab-panel hidden space-y-5">

    {{-- Story --}}
    <div class="acard">
        <div class="flex items-center gap-2.5 mb-5">
            <span class="text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></span>
            <div>
                <h3 class="font-bold text-[#0D0D0D] text-sm">Cerita / Story</h3>
                <p class="text-gray-400 text-xs">Paragraf cerita di halaman About</p>
            </div>
        </div>
        <div class="space-y-4">
            @foreach([
                ['1', 'Kopi Ranting berdiri sejak tahun 2023 dengan satu visi: menghadirkan kopi berkualitas tinggi dengan suasana hangat dan nyaman untuk semua orang.'],
                ['2', 'Berawal dari sebuah ruko kecil di Bengkulu, kami memulai perjalanan dengan semangat, biji kopi pilihan, dan tim barista yang berdedikasi.'],
                ['3', 'Hari ini, Kopi Ranting telah menjadi lebih dari sekadar cafe — kami adalah komunitas pecinta kopi.'],
            ] as $p)
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                    Paragraf {{ $p[0] }}
                </label>
                <textarea name="about_story_{{ $p[0] }}" rows="2"
                          class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none
                                 focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A]">{{ \App\Models\Setting::get('about_story_'.$p[0], $p[1]) }}</textarea>
            </div>
            @endforeach
        </div>
    </div>

    {{-- About Stats --}}
    <div class="acard">
        <div class="flex items-center gap-2.5 mb-5">
            <span class="text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg></span>
            <div>
                <h3 class="font-bold text-[#0D0D0D] text-sm">Stats About</h3>
                <p class="text-gray-400 text-xs">Angka di halaman About</p>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach([
                ['1', '2023', 'Berdiri'],
                ['2', '500+', 'Pelanggan'],
                ['3', '30+',  'Menu'],
            ] as $s)
            <div class="bg-[#FAF6F1] rounded-2xl p-4 border border-[#F0E9DF]">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">Stat {{ $s[0] }}</p>
                <div class="space-y-2">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Angka</label>
                        <input type="text" name="about_stat_{{ $s[0] }}_num"
                               value="{{ \App\Models\Setting::get('about_stat_'.$s[0].'_num', $s[1]) }}"
                               class="w-full border-2 border-gray-200 rounded-xl px-3 py-2 text-sm
                                      focus:outline-none focus:border-[#E8591A]">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Label</label>
                        <input type="text" name="about_stat_{{ $s[0] }}_label"
                               value="{{ \App\Models\Setting::get('about_stat_'.$s[0].'_label', $s[2]) }}"
                               class="w-full border-2 border-gray-200 rounded-xl px-3 py-2 text-sm
                                      focus:outline-none focus:border-[#E8591A]">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Keunggulan --}}
    <div class="acard">
        <div class="flex items-center gap-2.5 mb-5">
            <span class="text-xl">⭐</span>
            <div>
                <h3 class="font-bold text-[#0D0D0D] text-sm">Keunggulan</h3>
                <p class="text-gray-400 text-xs">4 card keunggulan di halaman About</p>
            </div>
        </div>
        <div class="space-y-4">
            @foreach([
                ['1', '🫘', 'Biji Kopi Premium',    'Single origin pilihan petani terbaik Nusantara.'],
                ['2', '<svg class="w-4 h-4 inline text-purple-600"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>', 'Barista Terlatih',     'Tim profesional berpengalaman, racik kopi sempurna.'],
                ['3', '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>', 'Suasana Nyaman',        'Desain cozy, WiFi kencang, cocok kerja & santai.'],
                ['4', '<svg class="w-4 h-4 inline text-orange-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>', 'Antar ke Rumah',        'Pengiriman cepat dengan ongkir terjangkau.'],
            ] as $k)
            <div class="bg-[#FAF6F1] rounded-2xl p-4 border border-[#F0E9DF]">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-3">{!! $k[1] !!} Keunggulan {{ $k[0] }}</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Judul</label>
                        <input type="text" name="about_keunggulan_{{ $k[0] }}_title"
                               value="{{ \App\Models\Setting::get('about_keunggulan_'.$k[0].'_title', $k[2]) }}"
                               class="w-full border-2 border-gray-200 rounded-xl px-3 py-2 text-sm
                                      focus:outline-none focus:border-[#E8591A]">
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Deskripsi</label>
                        <input type="text" name="about_keunggulan_{{ $k[0] }}_desc"
                               value="{{ \App\Models\Setting::get('about_keunggulan_'.$k[0].'_desc', $k[3]) }}"
                               class="w-full border-2 border-gray-200 rounded-xl px-3 py-2 text-sm
                                      focus:outline-none focus:border-[#E8591A]">
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>

{{-- Simpan --}}
<div class="mt-6 flex items-center gap-4 bg-white rounded-2xl border border-[#F0E9DF] px-6 py-4">
    <button type="submit"
            class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10]
                   text-white font-bold text-sm px-8 py-3 rounded-xl
                   transition-all duration-200 shadow-lg shadow-[#E8591A]/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Simpan Konten
    </button>
    <p class="text-xs text-gray-400">Perubahan langsung tampil di website</p>
</div>

</form>

@push('scripts')
<script>

function previewHeroImg(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('hero-preview-img').src = e.target.result;
            document.getElementById('hero-preview').classList.remove('hidden');
            document.getElementById('hero-upload-placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function showTab(tab) {
    document.querySelectorAll('.tab-panel').forEach(function(p){ p.classList.add('hidden'); });
    document.querySelectorAll('.tab-btn').forEach(function(b){
        b.classList.remove('bg-[#E8591A]','text-white','shadow-lg','shadow-[#E8591A]/20');
        b.classList.add('bg-white','text-gray-500','border','border-gray-200');
    });
    document.getElementById('tab-' + tab).classList.remove('hidden');
    var btn = document.getElementById('tab-btn-' + tab);
    btn.classList.remove('bg-white','text-gray-500','border','border-gray-200');
    btn.classList.add('bg-[#E8591A]','text-white','shadow-lg','shadow-[#E8591A]/20');
}
</script>
@endpush

@endsection