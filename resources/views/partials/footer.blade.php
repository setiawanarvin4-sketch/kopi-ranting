{{-- FILE: resources/views/partials/footer.blade.php --}}
{{-- Buat folder: resources/views/partials/ --}}
{{-- Lalu buat file footer.blade.php dengan isi ini --}}
{{-- Di layouts/app.blade.php ganti <footer>...</footer> dengan: @include('partials.footer') --}}

@php
use App\Models\FooterSetting;

$f_brand     = FooterSetting::get('brand_name',         'Kopi Ranting');
$f_tagline   = FooterSetting::get('tagline',            'Nikmati setiap tegukan kopi terbaik dengan suasana hangat dan nyaman. Sejak 2023.');
$f_copyright = FooterSetting::get('copyright_text',     '© ' . date('Y') . ' Kopi Ranting. All rights reserved.');
$f_made      = FooterSetting::get('made_with_text',     'Made with <svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h1a4 4 0 010 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8zm5-4h.01M11 4h.01"/></svg> in Bengkulu');
$f_wa        = FooterSetting::get('whatsapp_number',    '6281234567890');
$f_wa_disp   = FooterSetting::get('whatsapp_display',   '0812-3456-7890');
$f_address   = FooterSetting::get('address',            'Jl. Ranting No. 01, Bengkulu');
$f_email     = FooterSetting::get('email',              '');
$f_wdl       = FooterSetting::get('hours_weekday_label','Senin – Jumat');
$f_wdt       = FooterSetting::get('hours_weekday_time', '08.00 – 22.00');
$f_wel       = FooterSetting::get('hours_weekend_label','Sabtu – Minggu');
$f_wet       = FooterSetting::get('hours_weekend_time', '07.00 – 23.00');
$f_ig        = FooterSetting::get('social_instagram',   '');
$f_fb        = FooterSetting::get('social_facebook',    '');
$f_tt        = FooterSetting::get('social_tiktok',      '');
$f_ig_label  = FooterSetting::get('social_label',       '@kopiranting');
$f_links     = FooterSetting::getLinks();
$f_o1r       = FooterSetting::get('ongkir_1_range',     '0 – 2 km');
$f_o1p       = FooterSetting::get('ongkir_1_price',     'Rp 5.000');
$f_o2r       = FooterSetting::get('ongkir_2_range',     '3 – 5 km');
$f_o2p       = FooterSetting::get('ongkir_2_price',     'Rp 10.000');
$f_o3r       = FooterSetting::get('ongkir_3_range',     '> 5 km');
$f_o3p       = FooterSetting::get('ongkir_3_price',     'Rp 15.000');
@endphp

<footer class="bg-[#0D0D0D] text-white" style="padding-top: 80px;">

    {{-- ── MAIN SECTION ── --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 pb-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6">

            {{-- Col 1: Brand --}}
            <div class="sm:col-span-2 lg:col-span-1">
                {{-- Logo --}}
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-9 h-9 bg-[#E8591A] rounded-full flex items-center justify-center
            shadow-lg shadow-[#E8591A]/30 flex-shrink-0 overflow-hidden">

    <img src="{{ asset('images/logo.png') }}"
         alt="Logo Kopi Ranting"
         class="w-9 h-9 object-contain">
</div>
                    <span class="font-bold text-lg text-white"
                          style="font-family:'Cormorant Garamond',serif;">
                        {{ $f_brand }}
                    </span>
                </div>

                {{-- Tagline --}}
                <p class="text-white/40 text-sm leading-relaxed mb-5">{{ $f_tagline }}</p>

                {{-- WhatsApp --}}
                <a href="https://wa.me/{{ $f_wa }}" target="_blank"
                   class="inline-flex items-center gap-2 bg-green-600/10 border border-green-600/20
                          text-green-400 text-sm font-medium px-4 py-2.5 rounded-full
                          hover:bg-green-600/20 transition-all duration-200">
                    <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                        <path d="M12 0C5.373 0 0 5.373 0 12c0 2.132.558 4.13 1.533 5.863L0 24l6.318-1.508A11.93 11.93 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 21.818a9.795 9.795 0 01-5.011-1.378l-.36-.213-3.75.895.952-3.665-.234-.376A9.796 9.796 0 012.182 12C2.182 6.578 6.578 2.182 12 2.182c5.421 0 9.818 4.396 9.818 9.818 0 5.421-4.397 9.818-9.818 9.818z"/>
                    </svg>
                    {{ $f_wa_disp }}
                </a>
            </div>

            {{-- Col 2: Links --}}
            @if(!empty($f_links))
            <div>
                <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/30 mb-4">Menu</h4>
                <ul class="space-y-2.5">
                    @foreach($f_links as $link)
                    <li>
                        <a href="{{ $link['url'] }}"
                           class="text-sm text-white/50 hover:text-[#E8591A] transition-colors duration-200
                                  flex items-center gap-2 group">
                            <span class="w-1 h-1 bg-white/15 group-hover:bg-[#E8591A] rounded-full flex-shrink-0 transition-colors"></span>
                            {{ $link['label'] }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            @endif

            {{-- Col 3: Contact + Hours --}}
            <div>
                <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/30 mb-4">Kontak</h4>
                <div class="space-y-3 text-sm text-white/50 mb-6">
                    <p class="flex gap-2 items-start">
                        <svg class="w-4 h-4 text-[#E8591A] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="leading-relaxed">{{ $f_address }}</span>
                    </p>
                    @if($f_email)
                    <p class="flex gap-2 items-start">
                        <svg class="w-4 h-4 text-[#E8591A] flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:{{ $f_email }}" class="hover:text-[#E8591A] transition-colors break-all">
                            {{ $f_email }}
                        </a>
                    </p>
                    @endif
                </div>

                <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/30 mb-3">Jam Buka</h4>
                <div class="space-y-2 text-sm text-white/50">
                    <div class="flex justify-between gap-4">
                        <span class="flex-shrink-0">{{ $f_wdl }}</span>
                        <span class="text-white/70 font-medium whitespace-nowrap">{{ $f_wdt }}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="flex-shrink-0">{{ $f_wel }}</span>
                        <span class="text-white/70 font-medium whitespace-nowrap">{{ $f_wet }}</span>
                    </div>
                </div>
            </div>

            {{-- Col 4: Ongkir --}}
            <div>
                <h4 class="text-[10px] font-bold uppercase tracking-[0.2em] text-white/30 mb-4">Info Ongkir</h4>
                <div class="bg-white/5 rounded-2xl p-4 border border-white/5 space-y-2.5">
                    @foreach([
                        [$f_o1r, $f_o1p, 'bg-green-400'],
                        [$f_o2r, $f_o2p, 'bg-amber-400'],
                        [$f_o3r, $f_o3p, 'bg-red-400'],
                    ] as [$range, $price, $dot])
                    @if($range && $price)
                    <div class="flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full {{ $dot }} flex-shrink-0"></span>
                            <span class="text-white/40">{{ $range }}</span>
                        </div>
                        <span class="text-white/70 font-semibold">{{ $price }}</span>
                    </div>
                    @endif
                    @endforeach
                </div>

                @if($f_ig || $f_ig_label)
                <div class="mt-4 text-center py-3 px-4 bg-white/5 border border-white/5 rounded-2xl">
                    <p class="text-[10px] text-white/25 uppercase tracking-wider mb-1">Follow kami</p>
                    <a href="{{ $f_ig ?: '#' }}" target="_blank"
                       class="text-sm font-bold text-white/60 hover:text-[#E8591A] transition-colors">
                        {{ $f_ig_label }}
                    </a>
                </div>
                @endif
            </div>

        </div>
    </div>

    {{-- ── BOTTOM BAR ── --}}
    <div class="border-t border-white/10 mt-2">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-2">
                <p class="text-white/20 text-xs text-center sm:text-left">{{ $f_copyright }}</p>
                <p class="text-white/10 text-xs">{{ $f_made }}</p>
            </div>
        </div>
    </div>

</footer>