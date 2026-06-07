
    <style>
        .map-container iframe,
        .map-container > * {
            width: 100% !important;
            height: 100% !important;
            min-height: 100% !important;
            border: none !important;
            display: block;
        }
    </style>
{{-- FILE: resources/views/contact.blade.php --}}
@extends('layouts.app')
@section('title', 'Contact')

@section('content')

<section class="relative bg-[#0D0D0D] overflow-hidden" style="height:280px;">
    <div class="absolute inset-0">
        <img src="{{ asset('images/about.jpg') }}"
             alt="Contact" class="w-full h-full object-cover opacity-15">
    </div>
    <div class="absolute inset-0 bg-gradient-to-b from-transparent to-[#0D0D0D]"></div>
    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-12 h-full flex flex-col justify-end pb-10">
        <span class="text-[#E8591A] text-xs font-bold uppercase tracking-[0.25em] mb-2">— Kami Siap Membantu</span>
        <h1 class="font-bold text-5xl text-white" style="font-family:'Cormorant Garamond',serif;">
            Hubungi <em class="not-italic text-[#E8591A]">Kami</em>
        </h1>
    </div>
</section>

<section class="py-16 bg-[#FAF6F1] min-h-screen">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

            {{-- Cards --}}
            <div class="lg:col-span-2 space-y-4">

                {{-- WhatsApp --}}
                <div class="bg-white rounded-3xl p-7 border border-[#F0E9DF] hover:shadow-xl transition-all duration-300 group"
                     data-aos="fade-right">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-green-100 rounded-2xl flex items-center justify-center flex-shrink-0 group-hover:bg-green-200 transition-colors">
                            <svg class="w-7 h-7 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.132.558 4.13 1.533 5.863L0 24l6.318-1.508A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.011-1.378l-.36-.213-3.75.895.952-3.665-.234-.376A9.796 9.796 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182c5.421 0 9.818 4.396 9.818 9.818 0 5.421-4.397 9.818-9.818 9.818z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="font-bold text-[#0D0D0D] text-lg mb-1" style="font-family:'Cormorant Garamond',serif;">WhatsApp</p>
                            <p class="text-[#6B6B6B] text-sm mb-4">Chat langsung, respon cepat!</p>
                            <a href="https://wa.me/{{ $wa }}" target="_blank"
                               class="inline-flex items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-bold text-sm px-5 py-3 rounded-2xl transition-all duration-200 hover:shadow-lg">
                                {{ \App\Models\Setting::get('whatsapp_display', '0812-3456-7890') }}
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Lokasi --}}
                <div class="bg-white rounded-3xl p-7 border border-[#F0E9DF] hover:shadow-xl transition-all duration-300"
                     data-aos="fade-right" data-aos-delay="100">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-[#E8591A]/10 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-[#0D0D0D] text-lg mb-1" style="font-family:'Cormorant Garamond',serif;">Lokasi</p>
                            <p class="text-[#6B6B6B] text-sm leading-relaxed">{{ $address }}</p>
                        </div>
                    </div>
                </div>

                {{-- Jam --}}
                <div class="bg-white rounded-3xl p-7 border border-[#F0E9DF] hover:shadow-xl transition-all duration-300"
                     data-aos="fade-right" data-aos-delay="150">
                    <div class="flex items-start gap-4">
                        <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="font-bold text-[#0D0D0D] text-lg mb-2" style="font-family:'Cormorant Garamond',serif;">Jam Buka</p>
                            <div class="space-y-1 text-sm">
                                <div class="flex justify-between gap-8">
                                    <span class="text-[#6B6B6B]">
                                        {{ \App\Models\Setting::get('hours_weekday_label', 'Senin – Jumat') }}
                                    </span>

                                    <span class="font-semibold text-[#0D0D0D]">
                                        {{ \App\Models\Setting::get('hours_weekday_time', '08.00 – 22.00') }}
                                    </span>
                                                                    </div>
                                                                    <div class="flex justify-between gap-8">
                                                                        <span class="text-[#6B6B6B]">
                                        {{ \App\Models\Setting::get('hours_weekend_label', 'Sabtu – Minggu') }}
                                    </span>

                                    <span class="font-semibold text-[#0D0D0D]">
                                        {{ \App\Models\Setting::get('hours_weekend_time', '07.00 – 23.00') }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-3 flex items-center gap-2 text-xs text-green-600 font-medium">
                                <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                                Buka Sekarang
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Ongkir --}}
                <div class="bg-[#0D0D0D] rounded-3xl p-6" data-aos="fade-right" data-aos-delay="200">
                    <p class="text-xs font-bold uppercase tracking-wider text-white/30 mb-4">Info Ongkir</p>
                    @foreach([
                        ['0–4 km','Rp 5.000','bg-green-400'],
                        ['3–8 km','Rp 10.000','bg-amber-400'],
                        ['> 8 km','Rp 15.000','bg-red-400'],
                    ] as $o)
                    <div class="flex items-center justify-between mb-2.5">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full {{ $o[2] }}"></span>
                            <span class="text-white/50 text-sm">{{ $o[0] }}</span>
                        </div>
                        <span class="font-bold text-white text-sm">{{ $o[1] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Map --}}
            <div class="lg:col-span-3" data-aos="fade-left">
                <div class="bg-white rounded-3xl overflow-hidden border border-[#F0E9DF] shadow-sm h-full flex flex-col" style="min-height:520px;">
                    <div class="p-5 border-b border-[#F0E9DF] flex items-center justify-between">
                        <div>
                            <p class="font-bold text-[#0D0D0D]">Peta Lokasi</p>
                            <p class="text-[#6B6B6B] text-xs mt-0.5">
                                {{ \App\Models\Setting::get('cafe_name', 'Kopi Ranting') }}
                            </p>
                        </div>
                        <a href="https://maps.google.com/?q={{ urlencode($address) }}" target="_blank"
                           class="text-xs font-semibold text-[#E8591A] hover:underline flex items-center gap-1">
                            Buka di Maps
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    </div>
                    <div class="flex-1 relative" style="min-height:450px;">
                        @if($maps)
                            <div class="absolute inset-0 w-full h-full map-container">
                                {!! $maps !!}
                            </div>
                        @else
                        <div class="w-full h-full min-h-[450px] bg-[#FAF6F1] flex flex-col items-center justify-center gap-4">
                            <div class="w-16 h-16 bg-[#E8591A]/10 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-[#E8591A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="text-center">
                                <p class="font-bold text-[#0D0D0D] mb-1">
                                    {{ \App\Models\Setting::get('cafe_name', 'Kopi Ranting') }}
                                </p>
                                <p class="text-[#6B6B6B] text-sm">{{ $address }}</p>
                            </div>
                            <a href="https://maps.google.com/?q={{ urlencode($address) }}" target="_blank"
                               class="inline-flex items-center gap-2 bg-[#E8591A] text-white text-sm font-bold
                                      px-6 py-3 rounded-full hover:bg-[#C44A10] transition-colors">
                                Lihat di Google Maps
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection