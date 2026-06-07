{{-- FILE: resources/views/admin/footer/index.blade.php --}}
@extends('layouts.admin')
@section('title', 'Kelola Footer')
@section('subtitle', 'Ubah isi footer website tanpa edit koding')

@section('content')

<form action="{{ route('admin.footer.update') }}" method="POST" id="footer-form">
@csrf

{{-- ── TOP BAR ── --}}
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        {{-- Preview link --}}
        <a href="{{ route('home') }}" target="_blank"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#E8591A]
                  bg-white border border-gray-200 px-4 py-2.5 rounded-xl transition-colors font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Preview Website
        </a>
    </div>
    <button type="submit"
            class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10]
                   text-white font-bold text-sm px-7 py-2.5 rounded-xl
                   transition-all duration-200 shadow-lg shadow-[#E8591A]/20
                   hover:-translate-y-0.5 active:scale-[0.98]">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Simpan Semua Perubahan
    </button>
</div>

{{-- ── INFO BANNER ── --}}
<div class="bg-blue-50 border border-blue-100 rounded-2xl px-5 py-4 mb-6 flex items-start gap-3">
    <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <div>
        <p class="text-sm font-semibold text-blue-800">Cara Penggunaan</p>
        <p class="text-xs text-blue-600 mt-0.5">
            Edit field di bawah, lalu klik <strong>Simpan Semua Perubahan</strong>.
            Footer website akan langsung terupdate tanpa perlu edit koding.
            Kosongkan URL media sosial jika tidak ingin ditampilkan.
        </p>
    </div>
</div>

{{-- ── SECTIONS (Tab based) ── --}}
<div class="flex gap-2 flex-wrap mb-6" id="tab-nav">
    @php
    $tabOrder = ['general', 'contact', 'hours', 'links', 'social', 'ongkir'];
    $tabIcons = [
        'general' => '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3H5a2 2 0 00-2 2v2c0 5.523 4.477 10 10 10h2a2 2 0 002-2v-2a2 2 0 00-2-2h-2.586a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 009 7H7z"/></svg>', 'contact' => '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>', 'hours' => '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0"/></svg>',
        'links'   => '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>', 'social'  => '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>', 'ongkir' => '<svg class="w-4 h-4 inline text-orange-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>',
    ];
    $tabLabels = [
        'general' => 'Umum', 'contact' => 'Kontak', 'hours' => 'Jam Buka',
        'links'   => 'Link Menu', 'social' => 'Sosial Media', 'ongkir' => 'Ongkir',
    ];
    @endphp

    @foreach($tabOrder as $i => $grp)
    @if(isset($groups[$grp]))
    <button type="button"
            onclick="showTab('{{ $grp }}')"
            id="tab-btn-{{ $grp }}"
            class="tab-btn flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold
                   transition-all duration-200
                   {{ $i === 0 ? 'bg-[#E8591A] text-white shadow-lg shadow-[#E8591A]/20' : 'bg-white text-gray-500 border border-gray-200 hover:border-[#E8591A]/40 hover:text-[#E8591A]' }}">
        <span>{!! $tabIcons[$grp] ?? '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>' !!}</span>
        {{ $tabLabels[$grp] ?? $grp }}
    </button>
    @endif
    @endforeach
</div>

{{-- ── TAB PANELS ── --}}
@foreach($tabOrder as $i => $grp)
@if(isset($groups[$grp]))
<div id="tab-{{ $grp }}" class="tab-panel {{ $i !== 0 ? 'hidden' : '' }}">

    <div class="bg-white rounded-[20px] border border-[#F0E9DF] overflow-hidden">

        {{-- Panel Header --}}
        <div class="px-6 py-5 border-b border-[#F0E9DF] bg-[#FAF6F1]">
            <div class="flex items-center gap-3">
                <span class="text-2xl">{!! $tabIcons[$grp] ?? '<svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>' !!}</span>
                <div>
                    <h3 class="font-bold text-[#0D0D0D]">{{ $groupLabels[$grp]['label'] ?? $grp }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $groupLabels[$grp]['desc'] ?? '' }}</p>
                </div>
            </div>
        </div>

        {{-- Fields --}}
        <div class="p-6">
            @if($grp === 'links')
            {{-- LINKS: tampilkan berpasangan (label + url) --}}
            <div class="space-y-5">
                @php
                $linkItems = $groups[$grp]->keyBy('key');
                @endphp
                @for($n = 1; $n <= 6; $n++)
                <div class="bg-[#FAF6F1] rounded-2xl p-4 border border-[#F0E9DF]">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Link {{ $n }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        {{-- Label --}}
                        @php $labelKey = "link_{$n}_label"; $urlKey = "link_{$n}_url"; @endphp
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Teks Link</label>
                            <input type="text"
                                   name="settings[{{ $labelKey }}]"
                                   value="{{ old("settings.{$labelKey}", $linkItems[$labelKey]->value ?? '') }}"
                                   placeholder="Contoh: Menu Kami"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A] transition-colors">
                        </div>
                        {{-- URL --}}
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">URL / Path</label>
                            <input type="text"
                                   name="settings[{{ $urlKey }}]"
                                   value="{{ old("settings.{$urlKey}", $linkItems[$urlKey]->value ?? '') }}"
                                   placeholder="Contoh: /menu atau https://..."
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A] transition-colors">
                        </div>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-2">Kosongkan keduanya jika link tidak ingin ditampilkan</p>
                </div>
                @endfor
            </div>

            @elseif($grp === 'ongkir')
            {{-- ONGKIR: tampilkan berpasangan (range + price) --}}
            <div class="space-y-4">
                @php $ongkirItems = $groups[$grp]->keyBy('key'); @endphp
                @for($n = 1; $n <= 3; $n++)
                <div class="bg-[#FAF6F1] rounded-2xl p-4 border border-[#F0E9DF]">
                    @php
                    $colors = ['1'=>'bg-green-100 text-green-700','2'=>'bg-amber-100 text-amber-700','3'=>'bg-red-100 text-red-700'];
                    @endphp
                    <div class="flex items-center gap-2 mb-3">
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $colors[$n] ?? '' }}">Tier {{ $n }}</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @php $rangeKey = "ongkir_{$n}_range"; $priceKey = "ongkir_{$n}_price"; @endphp
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Range Jarak</label>
                            <input type="text"
                                   name="settings[{{ $rangeKey }}]"
                                   value="{{ old("settings.{$rangeKey}", $ongkirItems[$rangeKey]->value ?? '') }}"
                                   placeholder="Contoh: 0 – 2 km"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A] transition-colors">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Harga Ongkir</label>
                            <input type="text"
                                   name="settings[{{ $priceKey }}]"
                                   value="{{ old("settings.{$priceKey}", $ongkirItems[$priceKey]->value ?? '') }}"
                                   placeholder="Contoh: Rp 5.000"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A] transition-colors">
                        </div>
                    </div>
                </div>
                @endfor
            </div>

            @else
            {{-- DEFAULT: tampilkan field satu per satu --}}
            <div class="space-y-5">
                @foreach($groups[$grp] as $setting)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">
                        {{ $setting['label'] }}
                        @if(in_array($setting['key'], ['brand_name','whatsapp_number','address']))
                        <span class="text-red-500">*</span>
                        @endif
                    </label>

                    @if($setting['type'] === 'textarea')
                    <textarea name="settings[{{ $setting['key'] }}]"
                              rows="3"
                              class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm resize-none
                                     focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A] transition-colors">{{ old('settings.' . $setting['key'], $setting['value']) }}</textarea>

                    @elseif($setting['type'] === 'url')
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <input type="url"
                               name="settings[{{ $setting['key'] }}]"
                               value="{{ old('settings.' . $setting['key'], $setting['value']) }}"
                               placeholder="https://..."
                               class="w-full border-2 border-gray-200 rounded-2xl pl-10 pr-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A] transition-colors">
                    </div>

                    @elseif($setting['type'] === 'email')
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <input type="email"
                               name="settings[{{ $setting['key'] }}]"
                               value="{{ old('settings.' . $setting['key'], $setting['value']) }}"
                               placeholder="email@domain.com"
                               class="w-full border-2 border-gray-200 rounded-2xl pl-10 pr-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A] transition-colors">
                    </div>

                    @else
                    {{-- text default --}}
                    <input type="text"
                           name="settings[{{ $setting['key'] }}]"
                           value="{{ old('settings.' . $setting['key'], $setting['value']) }}"
                           class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#E8591A]/20 focus:border-[#E8591A] transition-colors">
                    @endif

                    @error('settings.' . $setting['key'])
                    <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
@endif
@endforeach

{{-- ── BOTTOM SAVE ── --}}
<div class="mt-6 flex items-center justify-between bg-white rounded-2xl border border-[#F0E9DF] px-6 py-4">
    <p class="text-sm text-gray-400">
        Perubahan langsung tampil di footer website setelah disimpan.
    </p>
    <button type="submit"
            class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10]
                   text-white font-bold text-sm px-7 py-3 rounded-xl
                   transition-all duration-200 shadow-lg shadow-[#E8591A]/20">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Simpan Semua Perubahan
    </button>
</div>

</form>

@push('scripts')
<script>
function showTab(group) {
    // Hide all panels
    document.querySelectorAll('.tab-panel').forEach(function(el) {
        el.classList.add('hidden');
    });
    // Reset all buttons
    document.querySelectorAll('.tab-btn').forEach(function(btn) {
        btn.className = btn.className
            .replace('bg-[#E8591A] text-white shadow-lg shadow-[#E8591A]/20', '')
            .trim();
        btn.classList.add('bg-white', 'text-gray-500', 'border', 'border-gray-200');
    });
    // Show target panel
    var panel = document.getElementById('tab-' + group);
    if (panel) panel.classList.remove('hidden');
    // Activate button
    var btn = document.getElementById('tab-btn-' + group);
    if (btn) {
        btn.classList.remove('bg-white', 'text-gray-500', 'border', 'border-gray-200');
        btn.classList.add('bg-[#E8591A]', 'text-white', 'shadow-lg', 'shadow-[#E8591A]/20');
    }
}
</script>
@endpush

@endsection