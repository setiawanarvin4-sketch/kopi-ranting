{{--
    FILE: resources/views/admin/products/_form.blade.php
    GANTI SELURUH ISI FILE LAMA
    Tambahan: field varian ice/hot dengan harga berbeda
--}}

<div class="space-y-6">

    {{-- ── INFO DASAR ── --}}
    <div>
        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4 pb-2 border-b border-[#F0E9DF]">
            Informasi Produk
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- Nama --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Nama Produk <span class="text-red-500">*</span>
                </label>
                <input type="text" name="name"
                       value="{{ old('name', $product->name ?? '') }}"
                       placeholder="Contoh: Kopsu Aren" required
                       class="w-full border-2 rounded-2xl px-4 py-2.5 text-sm transition-colors
                              focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A]
                              {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Kategori <span class="text-red-500">*</span>
                </label>
                <select name="category_id" id="category-select" required
                       onchange="handleCategoryChange(this)"
                        class="w-full border-2 rounded-2xl px-4 py-2.5 text-sm bg-white transition-colors
                               focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A]
                               {{ $errors->has('category_id') ? 'border-red-400' : 'border-gray-200' }}">
                    <option value="">— Pilih Kategori —</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}"
                        {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            {{-- Stok --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Jumlah Stok <span class="text-red-500">*</span>
                </label>
                <input type="number" name="stock"
                       value="{{ old('stock', $product->stock ?? 0) }}"
                       min="0" required
                       class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm transition-colors
                              focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A]">
                @error('stock') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>
    </div>

    {{-- ── VARIAN & HARGA ── --}}
    <div>
        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4 pb-2 border-b border-[#F0E9DF]">
            Varian & Harga
        </h3>

        {{-- Tipe varian --}}
        <div class="mb-5" id="variant-type-wrap">
            <label class="block text-sm font-medium text-gray-700 mb-3">Jenis Varian Produk</label>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="variant-selector">

                {{-- None --}}
                <label class="variant-option cursor-pointer">
                    <input type="radio" name="variant_type" value="none"
                           class="sr-only"
                           {{ old('variant_type', $product->variant_type ?? 'none') === 'none' ? 'checked' : '' }}
                           onchange="handleVariantChange(this.value)">
                    <div class="variant-card flex items-center gap-3 p-4 rounded-2xl border-2 transition-all duration-200
                                {{ old('variant_type', $product->variant_type ?? 'none') === 'none'
                                   ? 'border-[#E8591A] bg-[#E8591A]/5'
                                   : 'border-gray-200 hover:border-[#E8591A]/40' }}">
                        <span class="text-2xl"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h1a4 4 0 010 8h-1M3 8h14v9a4 4 0 01-4 4H7a4 4 0 01-4-4V8zm5-4h.01M11 4h.01"/></svg></span>
                        <div>
                            <p class="font-semibold text-sm text-[#0D0D0D]">Satu Harga</p>
                            <p class="text-xs text-gray-400 mt-0.5">Tidak ada varian (default)</p>
                        </div>
                    </div>
                </label>

                {{-- Ice / Hot --}}
                <label class="variant-option cursor-pointer">
                    <input type="radio" name="variant_type" value="ice_hot"
                           class="sr-only"
                           {{ old('variant_type', $product->variant_type ?? 'none') === 'ice_hot' ? 'checked' : '' }}
                           onchange="handleVariantChange(this.value)">
                    <div class="variant-card flex items-center gap-3 p-4 rounded-2xl border-2 transition-all duration-200
                                {{ old('variant_type', $product->variant_type ?? 'none') === 'ice_hot'
                                   ? 'border-[#E8591A] bg-[#E8591A]/5'
                                   : 'border-gray-200 hover:border-[#E8591A]/40' }}">
                        <span class="text-2xl"></span>
                        <div>
                            <p class="font-semibold text-sm text-[#0D0D0D]">Ice & Hot</p>
                            <p class="text-xs text-gray-400 mt-0.5">Harga berbeda untuk ice dan hot</p>
                        </div>
                    </div>
                </label>
            </div>
        </div>

        {{-- Harga fields --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

            {{-- Harga Hot / Normal --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5" id="price-hot-label">
                    Harga <span class="text-red-500">*</span>
                    <span id="price-hot-badge" class="hidden text-xs font-bold text-red-600 bg-red-50 px-2 py-0.5 rounded-full ml-1">HOT </span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                    <input type="number" name="price"
                           id="price-input"
                           value="{{ old('price', $product->price ?? '') }}"
                           placeholder="18000" min="0" required
                           class="w-full border-2 rounded-2xl pl-10 pr-4 py-2.5 text-sm transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A]
                                  {{ $errors->has('price') ? 'border-red-400' : 'border-gray-200' }}">
                </div>
                @error('price') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            {{-- Harga Ice (conditional) --}}
            <div id="price-ice-wrapper" class="{{ old('variant_type', $product->variant_type ?? 'none') === 'ice_hot' ? '' : 'hidden' }}">
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Harga ICE  <span class="text-blue-500">*</span>
                </label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">Rp</span>
                    <input type="number" name="price_ice"
                           id="price-ice-input"
                           value="{{ old('price_ice', $product->price_ice ?? '') }}"
                           placeholder="20000" min="0"
                           class="w-full border-2 border-blue-200 rounded-2xl pl-10 pr-4 py-2.5 text-sm transition-colors
                                  focus:outline-none focus:ring-2 focus:ring-blue-300/40 focus:border-blue-400
                                  bg-blue-50/30">
                </div>
                <p class="text-xs text-gray-400 mt-1.5">Biasanya Ice lebih mahal karena tambahan es dan topping</p>
            </div>
        </div>

        {{-- Catatan varian --}}
        <div class="mt-4" id="variant-note-wrapper"
             style="{{ old('variant_type', $product->variant_type ?? 'none') === 'ice_hot' ? '' : 'display:none' }}">
            <label class="block text-sm font-medium text-gray-700 mb-1.5">
                Catatan Varian <span class="text-gray-400 font-normal">(opsional)</span>
            </label>
            <input type="text" name="variant_note"
                   value="{{ old('variant_note', $product->variant_note ?? '') }}"
                   placeholder="Contoh: Bisa custom tingkat manis, tambah cream +Rp3.000"
                   class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm transition-colors
                          focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A]">
            <p class="text-xs text-gray-400 mt-1">Akan tampil di bawah pilihan varian pada modal pesan</p>
        </div>
    </div>

    {{-- ── OPSI TAMPIL ── --}}
    <div>
        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4 pb-2 border-b border-[#F0E9DF]">
            Opsi Tampil
        </h3>
        <div class="flex flex-wrap gap-6">

            {{-- Featured --}}
            <label class="flex items-start gap-3 cursor-pointer group">
                <div class="relative mt-0.5 flex-shrink-0">
                    <input type="hidden" name="is_featured" value="0">
                    <input type="checkbox" name="is_featured" value="1" class="sr-only peer"
                           {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-gray-200 peer-checked:bg-[#E8591A] rounded-full transition-colors"></div>
                    <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Produk Unggulan ⭐</p>
                    <p class="text-xs text-gray-400">Tampil di halaman beranda</p>
                </div>
            </label>

            {{-- Active --}}
            <label class="flex items-start gap-3 cursor-pointer group">
                <div class="relative mt-0.5 flex-shrink-0">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                           {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-gray-200 peer-checked:bg-green-500 rounded-full transition-colors"></div>
                    <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-700">Produk Aktif</p>
                    <p class="text-xs text-gray-400">Tampil di halaman menu publik</p>
                </div>
            </label>
        </div>
    </div>

    {{-- ── GAMBAR ── --}}
    <div>
        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4 pb-2 border-b border-[#F0E9DF]">
            Gambar Produk
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
            <div>
                <label for="product-img"
                       class="group flex flex-col items-center justify-center w-full h-36
                              border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer
                              hover:border-[#E8591A] hover:bg-orange-50/30 transition-all">
                    <div class="flex flex-col items-center gap-2 text-gray-400 group-hover:text-[#E8591A] transition-colors">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm font-medium">Klik untuk upload gambar</p>
                        <p class="text-xs" id="img-filename">JPG, PNG, WebP · Maks 2MB</p>
                    </div>
                    <input type="file" id="product-img" name="image"
                           accept="image/jpeg,image/png,image/webp"
                           class="hidden" onchange="previewProductImage(this)">
                </label>
                @error('image') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
            <div>
                <p class="text-sm font-medium text-gray-700 mb-1.5">Preview</p>
                <div class="w-full h-36 rounded-2xl overflow-hidden bg-[#FAF6F1] border border-gray-200 flex items-center justify-center">
                    @if(isset($product) && $product->image && \Storage::disk('public')->exists($product->image))
                        <img id="product-img-preview" src="{{ $product->image_url }}" alt="{{ $product->name }}"
                             class="w-full h-full object-cover">
                    @else
                        <div id="img-placeholder" class="text-gray-300 text-center">
                            <svg class="w-10 h-10 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-xs mt-1">Preview gambar</p>
                        </div>
                        <img id="product-img-preview" src="" alt="" class="w-full h-full object-cover hidden">
                    @endif
                </div>
                @if(isset($product) && $product->image)
                <p class="text-xs text-gray-400 mt-1.5">Upload baru untuk mengganti gambar.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
// ── Variant Toggle ───────────────────────────────────────────
function handleCategoryChange(sel) {
    var txt = sel.options[sel.selectedIndex] ? sel.options[sel.selectedIndex].text.toLowerCase() : '';
    var isFood = txt.indexOf('food') !== -1 || txt.indexOf('snack') !== -1;
    var wrap = document.getElementById('variant-type-wrap');
    if (wrap) wrap.style.display = isFood ? 'none' : '';
    if (isFood) {
        var noneRadio = document.querySelector('input[name="variant_type"][value="none"]');
        if (noneRadio) { noneRadio.checked = true; handleVariantChange('none'); }
    }
}

function handleVariantChange(value) {
    var iceWrapper    = document.getElementById('price-ice-wrapper');
    var noteWrapper   = document.getElementById('variant-note-wrapper');
    var hotBadge      = document.getElementById('price-hot-badge');
    var priceIceInput = document.getElementById('price-ice-input');

    // Update card styles
    document.querySelectorAll('.variant-card').forEach(function(card) {
        card.classList.remove('border-[#E8591A]', 'bg-[#E8591A]/5');
        card.classList.add('border-gray-200');
    });
    var selectedCard = document.querySelector('input[name="variant_type"]:checked')
        ?.closest('.variant-option')?.querySelector('.variant-card');
    if (selectedCard) {
        selectedCard.classList.remove('border-gray-200');
        selectedCard.classList.add('border-[#E8591A]', 'bg-[#E8591A]/5');
    }

    if (value === 'ice_hot') {
        iceWrapper.classList.remove('hidden');
        noteWrapper.style.display = '';
        hotBadge.classList.remove('hidden');
        priceIceInput.setAttribute('required', 'required');
    } else {
        iceWrapper.classList.add('hidden');
        noteWrapper.style.display = 'none';
        hotBadge.classList.add('hidden');
        priceIceInput.removeAttribute('required');
    }
}

// ── Image Preview ────────────────────────────────────────────
function previewProductImage(input) {
    var file = input.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran file melebihi 2MB!');
        input.value = '';
        return;
    }
    document.getElementById('img-filename').textContent = file.name;
    var reader = new FileReader();
    reader.onload = function(e) {
        var preview = document.getElementById('product-img-preview');
        var placeholder = document.getElementById('img-placeholder');
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
}

// ── Init ─────────────────────────────────────────────────────
function initForm() {
    var checked = document.querySelector('input[name="variant_type"]:checked');
    if (checked) handleVariantChange(checked.value);

    // Cek kategori saat load
    var sel = document.getElementById('category-select');
    if (sel) handleCategoryChange(sel);

    // Click on card also selects radio
    document.querySelectorAll('.variant-option').forEach(function(opt) {
        opt.addEventListener('click', function() {
            var radio = opt.querySelector('input[type="radio"]');
            if (radio) { radio.checked = true; handleVariantChange(radio.value); }
        });
    });
}

// Jalankan sesegera mungkin (inline + DOMContentLoaded sebagai fallback)
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initForm);
} else {
    initForm();
}
</script>