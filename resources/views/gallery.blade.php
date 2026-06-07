{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/gallery.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.app')
@section('title', 'Galeri')

@section('content')
<section class="relative bg-[#0D0D0D] overflow-hidden" style="height:280px;">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=1920&q=80"
             alt="Galeri" class="w-full h-full object-cover opacity-20">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-[#0D0D0D]/50 to-[#0D0D0D]"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 h-full flex flex-col justify-end pb-10">
        <span class="text-[#E8591A] text-xs font-bold uppercase tracking-[0.25em] mb-2">— Momen Terbaik</span>
        <h1 class="font-bold text-5xl text-white" style="font-family:'Cormorant Garamond',serif;">Dokumentasi</h1>
    </div>
</section>

<section class="py-12 bg-[#0D0D0D] min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @php
        $placeholders = [
            'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=600&q=80',
            'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?w=600&q=80',
            'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=600&q=80',
            'https://images.unsplash.com/photo-1509042239860-f550ce710b93?w=600&q=80',
            'https://images.unsplash.com/photo-1442512595331-e89e73853f31?w=600&q=80',
            'https://images.unsplash.com/photo-1554118811-1e0d58224f24?w=600&q=80',
            'https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=600&q=80',
            'https://images.unsplash.com/photo-1600093463592-8e36ae95ef56?w=600&q=80',
        ];
        $displayItems = $galleries->isEmpty()
            ? collect($placeholders)->map(fn($url, $i) => (object)['image_url'=>$url, 'title'=>'Suasana Kopi Ranting'])
            : $galleries;
        @endphp

        <div class="columns-2 md:columns-3 lg:columns-4 gap-3 space-y-3">
            @foreach($displayItems as $i => $item)
            <div class="group relative overflow-hidden rounded-2xl mb-3 cursor-pointer break-inside-avoid"
                 data-aos="fade-up" data-aos-delay="{{ ($i % 4) * 50 }}"
                 onclick="openLightbox('{{ $item->image_url }}', '{{ addslashes($item->title) }}')">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}"
                     class="w-full object-cover group-hover:scale-110 transition-transform duration-600 rounded-2xl"
                     loading="lazy">
                <div class="absolute inset-0 bg-black/0 group-hover:bg-black/50 transition-all duration-300 rounded-2xl
                            flex items-center justify-center">
                    <div class="opacity-0 group-hover:opacity-100 transition-all duration-300 translate-y-2 group-hover:translate-y-0 text-center px-4">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center border border-white/30 mx-auto mb-2">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"/>
                            </svg>
                        </div>
                        <p class="text-white text-xs font-semibold">{{ $item->title }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <p class="text-center text-white/20 text-sm mt-12">Ikuti kami di Instagram <a href="#" class="text-[#E8591A]">@kopiranting</a></p>
    </div>
</section>

{{-- Lightbox --}}
<div id="lightbox"
     class="fixed inset-0 z-[200] bg-black/90 backdrop-blur-md flex items-center justify-center p-4
            opacity-0 pointer-events-none transition-opacity duration-300"
     onclick="closeLightbox()">
    <button class="absolute top-5 right-5 w-10 h-10 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center text-white transition-colors">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
    <div class="max-w-4xl max-h-[80vh] relative" onclick="event.stopPropagation()">
        <img id="lightbox-img" src="" alt="" class="max-w-full max-h-[80vh] object-contain rounded-2xl shadow-2xl">
        <p id="lightbox-caption" class="text-white/60 text-sm text-center mt-3"></p>
    </div>
</div>

@push('scripts')
<script>
function openLightbox(src, caption) {
    var lb = document.getElementById('lightbox');
    document.getElementById('lightbox-img').src = src;
    document.getElementById('lightbox-caption').textContent = caption || '';
    lb.classList.remove('opacity-0','pointer-events-none');
    document.body.style.overflow = 'hidden';
}
function closeLightbox() {
    var lb = document.getElementById('lightbox');
    lb.classList.add('opacity-0','pointer-events-none');
    document.body.style.overflow = '';
}
document.addEventListener('keydown', function(e) { if(e.key==='Escape') closeLightbox(); });
</script>
@endpush
@endsection