{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/promos/edit.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Edit Promo')
 
@section('content')
<div class="max-w-2xl">
    <div class="acard">
        <form action="{{ route('admin.promos.update', $promo) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Promo <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $promo->title) }}" required
                       class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A] transition-colors">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi</label>
                <textarea name="description" rows="3"
                          class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A] transition-colors">{{ old('description', $promo->description) }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Label Diskon</label>
                <input type="text" name="discount_label" value="{{ old('discount_label', $promo->discount_label) }}"
                       class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A] transition-colors">
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-1.5">
                    Produk Terkait <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <select name="product_id"
                        class="w-full border-2 border-gray-200 rounded-xl px-4 py-2.5 text-sm
                            focus:outline-none focus:ring-2 focus:ring-[#E8591A]/25 focus:border-[#E8591A]">
                    <option value="">— Tidak terkait produk —</option>
                    @foreach(\App\Models\Product::where('is_active', true)->orderBy('name')->get() as $p)
                    <option value="{{ $p->id }}"
                            {{ old('product_id', $promo->product_id ?? '') == $p->id ? 'selected' : '' }}>
                        {{ $p->name }} — {{ $p->formatted_price }}
                    </option>
                    @endforeach
                </select>
                <p class="text-[10px] text-gray-400 mt-1">
                    Pilih produk agar tombol "Beli Sekarang" bisa langsung tambah ke keranjang
                </p>
            </div>

            {{-- Harga Promo --}}
            <div class="bg-[#FAF6F1] rounded-2xl p-4 border border-[#F0E9DF] space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-gray-500"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Pengaturan Harga Diskon</p>
                <p class="text-[10px] text-gray-400">Isi salah satu — Harga Promo lebih prioritas dari Persentase</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">
                            Harga Promo (Rp)
                        </label>
                        <input type="number" name="promo_price" min="0"
                               value="{{ old('promo_price', $promo->promo_price) }}"
                               placeholder="Contoh: 10000"
                               class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                      focus:outline-none focus:border-[#E8591A]">
                        <p class="text-[10px] text-gray-400 mt-1">Kosongkan jika pakai persentase</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1.5">
                            Diskon (%)
                        </label>
                        <input type="number" name="discount_percent" min="0" max="100"
                               value="{{ old('discount_percent', $promo->discount_percent) }}"
                               placeholder="Contoh: 20"
                               class="w-full border-2 border-gray-200 rounded-xl px-3 py-2.5 text-sm
                                      focus:outline-none focus:border-[#E8591A]">
                        <p class="text-[10px] text-gray-400 mt-1">Kosongkan jika pakai harga manual</p>
                    </div>
                </div>
                @if($promo->product)
                <div class="bg-white rounded-xl p-3 border border-[#F0E9DF] text-xs">
                    <span class="text-gray-500">Harga normal: </span>
                    <span class="font-bold text-[#0D0D0D]">{{ $promo->product->formatted_price }}</span>
                    @if($promo->promo_price)
                    <span class="ml-2 text-green-600 font-bold">→ Promo: Rp {{ number_format($promo->promo_price, 0, ',', '.') }}</span>
                    @elseif($promo->discount_percent)
                    <span class="ml-2 text-green-600 font-bold">→ Diskon {{ $promo->discount_percent }}%: Rp {{ number_format($promo->final_price, 0, ',', '.') }}</span>
                    @endif
                </div>
                @endif
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Gambar</label>
                @if($promo->image)
                <div class="mb-2">
                    <img src="{{ $promo->image_url }}" class="w-24 h-16 object-cover rounded-xl">
                    <p class="text-xs text-gray-400 mt-1">Upload baru untuk mengganti</p>
                </div>
                @endif
                <input type="file" name="image" accept="image/*"
                       class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm text-gray-600
                              file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-medium file:bg-[#E8591A] file:text-white hover:file:bg-[#C44A10] transition-colors">
            </div>
            <label class="flex items-center gap-3 cursor-pointer">
                <div class="relative flex-shrink-0">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $promo->is_active) ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-gray-200 peer-checked:bg-green-500 rounded-full transition-colors"></div>
                    <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                </div>
                <span class="text-sm font-medium text-gray-700">Promo Aktif</span>
            </label>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm px-6 py-2.5 rounded-2xl transition-colors">Update</button>
                <a href="{{ route('admin.promos.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-2.5">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection