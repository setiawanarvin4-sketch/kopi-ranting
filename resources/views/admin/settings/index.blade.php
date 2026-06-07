{{--
    FILE: resources/views/admin/settings/index.blade.php
    GANTI SELURUH ISI
--}}
@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('subtitle', 'Kelola informasi cafe yang tampil di website Contact')

@section('content')
<div class="max-w-2xl">
{{-- ── QRIS UPLOAD ── --}}
        <div class="acard">
            <div class="flex items-center gap-2.5 mb-5">
                <span class="text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg></span>
                <div>
                    <h3 class="font-bold text-[#0D0D0D] text-sm">Gambar QRIS</h3>
                    <p class="text-gray-400 text-xs">Upload QR code untuk pembayaran customer</p>
                </div>
            </div>

            @php $qrisImg = \App\Models\Setting::get('qris_image'); @endphp

            @if($qrisImg && file_exists(public_path('images/' . $qrisImg)))
            <div class="flex items-center gap-4 mb-4 p-3 bg-[#FAF6F1] rounded-2xl border border-[#F0E9DF]">
                <img src="{{ asset('images/' . $qrisImg) }}" alt="QRIS"
                     class="w-20 h-20 object-contain rounded-xl border border-[#F0E9DF] bg-white p-1">
                <div>
                    <p class="font-semibold text-sm text-[#0D0D0D]">QRIS aktif</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $qrisImg }}</p>
                    <p class="text-xs text-green-600 mt-1"><svg class="w-4 h-4 inline text-green-600"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Tampil di halaman checkout</p>
                </div>
            </div>
            @else
            <div class="mb-4 p-3 bg-amber-50 border border-amber-200 rounded-2xl">
                <p class="text-xs text-amber-700"><svg class="w-4 h-4 inline text-red-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> QRIS belum diupload. Customer tidak bisa lihat QR untuk bayar.</p>
            </div>
            @endif

            <form action="{{ route('admin.settings.upload-qris') }}" method="POST"
                  enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div class="border-2 border-dashed border-gray-200 rounded-2xl p-5 text-center
                            hover:border-[#E8591A] transition-colors cursor-pointer"
                     onclick="document.getElementById('qris-file').click()">
                    <div id="qris-preview" class="hidden mb-3">
                        <img id="qris-preview-img" src="" alt=""
                             class="w-32 h-32 object-contain rounded-xl mx-auto border border-gray-200">
                    </div>
                    <div id="qris-placeholder">
                        <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm text-gray-400">Klik untuk pilih gambar QRIS</p>
                        <p class="text-xs text-gray-300 mt-1">JPG, PNG, WebP — maks 2MB</p>
                    </div>
                    <input type="file" id="qris-file" name="qris_image"
                           accept="image/*" class="hidden"
                           onchange="previewQris(this)">
                </div>
                <button type="submit"
                        class="w-full bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold
                               text-sm py-3 rounded-xl transition-colors">
                    Upload QRIS Baru
                </button>
            </form>
        </div>
    <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-5">
        @csrf

        {{-- ── INFO CAFE ── --}}
        <div class="acard">
            <div class="flex items-center gap-2.5 mb-5">
                <div>
                    <h3 class="font-bold text-[#0D0D0D] text-sm">Informasi Cafe</h3>
                    <p class="text-gray-400 text-xs">Tampil di Halaman Contact diatas Maps</p>
                </div>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                        Nama Cafe <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="cafe_name"
                           value="{{ old('cafe_name', \App\Models\Setting::get('cafe_name', 'Kopi Ranting')) }}"
                           required
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">
                    @error('cafe_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                        Tagline / Slogan
                    </label>
                    <textarea name="tagline" rows="2"
                              class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none
                                     focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">{{ old('tagline', \App\Models\Setting::get('tagline', '')) }}</textarea>
                </div>
            </div>
        </div>

        

        {{-- ── KONTAK ── --}}
        <div class="acard">
            <div class="flex items-center gap-2.5 mb-5">
                <span class="text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg></span>
                <div>
                    <h3 class="font-bold text-[#0D0D0D] text-sm">Kontak</h3>
                    <p class="text-gray-400 text-xs">WhatsApp, alamat, dan email</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                            Nomor WhatsApp <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="whatsapp_number"
                               value="{{ old('whatsapp_number', \App\Models\Setting::get('whatsapp_number', '6281234567890')) }}"
                               placeholder="6281234567890" required
                               class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">
                        <p class="text-[10px] text-gray-400 mt-1">Format: 628xxx (tanpa + dan spasi)</p>
                        @error('whatsapp_number') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                            Tampilan Nomor WA
                        </label>
                        <input type="text" name="whatsapp_display"
                               value="{{ old('whatsapp_display', \App\Models\Setting::get('whatsapp_display', '0812-3456-7890')) }}"
                               placeholder="0812-3456-7890"
                               class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">
                        <p class="text-[10px] text-gray-400 mt-1">Yang tampil di footer website</p>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                        Alamat Cafe <span class="text-red-500">*</span>
                    </label>
                    <textarea name="address" rows="2" required
                              class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none
                                     focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">{{ old('address', \App\Models\Setting::get('address', '')) }}</textarea>
                    @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                        Email <span class="text-gray-400 font-normal">(opsional)</span>
                    </label>
                    <input type="email" name="email"
                           value="{{ old('email', \App\Models\Setting::get('email', '')) }}"
                           placeholder="hello@kopiranting.com"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">
                </div>
            </div>
        </div>

        {{-- ── JAM BUKA ── --}}
        <div class="acard">
            <div class="flex items-center gap-2.5 mb-5">
                <span class="text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0"/></svg></span>
                <div>
                    <h3 class="font-bold text-[#0D0D0D] text-sm">Jam Operasional</h3>
                    <p class="text-gray-400 text-xs">Jam buka yang tampil di website dan footer</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                        Label Hari Kerja
                    </label>
                    <input type="text" name="hours_weekday_label"
                           value="{{ old('hours_weekday_label', \App\Models\Setting::get('hours_weekday_label', 'Senin – Jumat')) }}"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                        Jam Hari Kerja
                    </label>
                    <input type="text" name="hours_weekday_time"
                           value="{{ old('hours_weekday_time', \App\Models\Setting::get('hours_weekday_time', '08.00 – 22.00')) }}"
                           placeholder="08.00 – 22.00"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                        Label Akhir Pekan
                    </label>
                    <input type="text" name="hours_weekend_label"
                           value="{{ old('hours_weekend_label', \App\Models\Setting::get('hours_weekend_label', 'Sabtu – Minggu')) }}"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                        Jam Akhir Pekan
                    </label>
                    <input type="text" name="hours_weekend_time"
                           value="{{ old('hours_weekend_time', \App\Models\Setting::get('hours_weekend_time', '07.00 – 23.00')) }}"
                           placeholder="07.00 – 23.00"
                           class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">
                </div>
            </div>
        </div>

        {{-- ── MAPS EMBED ── --}}
        <div class="acard">
            <div class="flex items-center gap-2.5 mb-5">
                <span class="text-xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg></span>
                <div>
                    <h3 class="font-bold text-[#0D0D0D] text-sm">Google Maps Embed</h3>
                    <p class="text-gray-400 text-xs">
                        Buka
                        <a href="https://maps.google.com" target="_blank" class="text-[#E8591A] hover:underline">
                            Google Maps
                        </a>
                        → cari lokasi → Share → Embed a map → salin kode &lt;iframe&gt;
                    </p>
                </div>
            </div>

            <textarea name="maps_embed" rows="4"
                      placeholder='<iframe src="https://www.google.com/maps/embed?..." width="600" height="450" ...></iframe>'
                      class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm resize-none font-mono text-xs
                             focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A] transition-colors">{{ old('maps_embed', \App\Models\Setting::get('maps_embed', '')) }}</textarea>
            <p class="text-xs text-gray-400 mt-1.5">Kosongkan jika tidak ingin tampilkan peta.</p>
        </div>

        {{-- ── PREVIEW DATA TERSIMPAN ── --}}
        <div class="bg-[#FAF6F1] rounded-2xl border border-[#F0E9DF] p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Data Tersimpan Saat Ini</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                @foreach([
                    ['Nama Cafe',  'cafe_name'],
                    ['WA Number',  'whatsapp_number'],
                    ['Alamat',     'address'],
                    ['Jam Kerja',  'hours_weekday_time'],
                    ['Jam Weekend','hours_weekend_time'],
                ] as $row)
                <div class="flex gap-2">
                    <span class="text-gray-400 text-xs w-24 flex-shrink-0 pt-0.5">{{ $row[0] }}</span>
                    <span class="font-medium text-[#0D0D0D] text-xs break-all">
                        {{ \App\Models\Setting::get($row[1], '—') ?: '—' }}
                    </span>
                </div>
                @endforeach
            </div>
            <p class="text-[10px] text-gray-400 mt-3">
                <svg class="w-4 h-4 inline text-amber-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg> Jika data di atas sudah benar tapi footer belum berubah,
                jalankan: <code class="bg-gray-200 px-1 rounded">php artisan cache:clear</code>
            </p>
        </div>

        {{-- ── ONGKIR ── --}}
        <div class="acard">
            <div class="flex items-center gap-2.5 mb-5">
                <span class="text-xl"><svg class="w-4 h-4 inline text-orange-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg></span>
                <div>
                    <h3 class="font-bold text-[#0D0D0D] text-sm">Ongkos Kirim</h3>
                    <p class="text-gray-400 text-xs">Ubah harga ongkir — otomatis berubah di checkout</p>
                </div>
            </div>
            <div class="space-y-3">

                {{-- Tier 1 --}}
                <div class="bg-green-50 border border-green-100 rounded-2xl p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-green-400"></span>
                        <span class="text-xs font-bold text-green-700 uppercase tracking-wider">Tier 1 — Dekat</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Maksimal Jarak (km)</label>
                            <input type="number" name="ongkir_1_km_max" step="0.5" min="0"
                                   value="{{ old('ongkir_1_km_max', \App\Models\Setting::get('ongkir_1_km_max', 2)) }}"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-400">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: 2 → berarti 0 sampai 2 km</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Harga Ongkir (Rp)</label>
                            <input type="number" name="ongkir_1_price" min="0" step="500"
                                   value="{{ old('ongkir_1_price', \App\Models\Setting::get('ongkir_1_price', 5000)) }}"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-400">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: 5000</p>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">⏱ Estimasi Waktu</label>
                            <input type="text" name="ongkir_1_estimasi"
                                   value="{{ old('ongkir_1_estimasi', \App\Models\Setting::get('ongkir_1_estimasi', '10 – 15 menit')) }}"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-green-300 focus:border-green-400">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: 10 – 15 menit</p>
                        </div>
                    </div>
                </div>


                {{-- Tier 2 --}}
                <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                        <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">Tier 2 — Sedang</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Maksimal Jarak (km)</label>
                            <input type="number" name="ongkir_2_km_max" step="0.5" min="0"
                                   value="{{ old('ongkir_2_km_max', \App\Models\Setting::get('ongkir_2_km_max', 5)) }}"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-amber-300 focus:border-amber-400">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: 5 → berarti 2 sampai 5 km</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Harga Ongkir (Rp)</label>
                            <input type="number" name="ongkir_2_price" min="0" step="500"
                                   value="{{ old('ongkir_2_price', \App\Models\Setting::get('ongkir_2_price', 10000)) }}"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-amber-300 focus:border-amber-400">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: 10000</p>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">⏱ Estimasi Waktu</label>
                            <input type="text" name="ongkir_2_estimasi"
                                   value="{{ old('ongkir_2_estimasi', \App\Models\Setting::get('ongkir_2_estimasi', '20 – 30 menit')) }}"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-amber-300 focus:border-amber-400">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: 20 – 30 menit</p>
                        </div>
                    </div>
                </div>

                {{-- Tier 3 --}}
                <div class="bg-red-50 border border-red-100 rounded-2xl p-4">
                    <div class="flex items-center gap-2 mb-3">
                        <span class="w-2 h-2 rounded-full bg-red-400"></span>
                        <span class="text-xs font-bold text-red-700 uppercase tracking-wider">Tier 3 — Jauh</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Jarak</label>
                            <div class="w-full border-2 border-gray-100 rounded-xl px-3 py-2.5 text-sm bg-gray-50 text-gray-400">
                                Lebih dari Tier 2
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1">Otomatis untuk jarak di atas Tier 2</p>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">Harga Ongkir (Rp)</label>
                            <input type="number" name="ongkir_3_price" min="0" step="500"
                                   value="{{ old('ongkir_3_price', \App\Models\Setting::get('ongkir_3_price', 15000)) }}"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-400">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: 15000</p>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-medium text-gray-500 mb-1.5">⏱ Estimasi Waktu</label>
                            <input type="text" name="ongkir_3_estimasi"
                                   value="{{ old('ongkir_3_estimasi', \App\Models\Setting::get('ongkir_3_estimasi', '30 – 60 menit')) }}"
                                   class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                          focus:outline-none focus:ring-2 focus:ring-red-300 focus:border-red-400">
                            <p class="text-[10px] text-gray-400 mt-1">Contoh: 30 – 60 menit</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── TOMBOL SIMPAN ── --}}
        <div class="flex items-center gap-4">
            <button type="submit"
                    class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10]
                           text-white font-bold text-sm px-8 py-3 rounded-xl
                           transition-all duration-200 shadow-lg shadow-[#E8591A]/20
                           hover:-translate-y-0.5 active:scale-[0.98]">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Pengaturan
            </button>
            <p class="text-xs text-gray-400">Perubahan langsung aktif setelah disimpan</p>
        </div>

    </form>
    
</div>
@push('scripts')
<script>
function previewQris(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('qris-preview-img').src = e.target.result;
            document.getElementById('qris-preview').classList.remove('hidden');
            document.getElementById('qris-placeholder').classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection