{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/products/index.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Produk')
@section('subtitle', 'Kelola semua produk menu')

@section('content')

{{-- Toolbar --}}
<div class="flex items-center justify-between mb-5">
    <div>
        <p class="text-sm text-gray-500">Menampilkan <span id="visible-count">{{ $products->count() }}</span> produk</p>
    </div>
    <a href="{{ route('admin.products.create') }}"
       class="flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm px-5 py-2.5 rounded-2xl transition-colors shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Produk
    </a>
</div>

{{-- Search + Kategori (bersampingan) --}}
<div class="bg-white rounded-2xl border border-[#F0E9DF] p-4 mb-5">
    <div class="flex gap-3">
        {{-- Dropdown Kategori (kiri) --}}
        <div class="relative">
            <select id="category-filter"
                    onchange="filterCategory(this.value)"
                    style="-webkit-appearance:none;-moz-appearance:none;appearance:none;"
                    class="pl-4 pr-10 py-2.5 border-2 border-gray-200 rounded-xl text-sm font-medium
                           focus:outline-none focus:border-[#E8591A] transition-colors bg-white cursor-pointer min-w-[160px]">
                <option value="all">Semua Kategori</option>
                @foreach(\App\Models\Category::orderBy('name')->get() as $cat)
                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </div>

        {{-- Search otomatis (kanan) --}}
        <div class="relative flex-1">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
            </svg>
            <input type="text" id="product-search" placeholder="Cari produk..."
                   oninput="filterProducts()"
                   class="w-full pl-10 pr-4 py-2.5 border-2 border-gray-200 rounded-xl text-sm
                          focus:outline-none focus:border-[#E8591A] transition-colors">
        </div>
    </div>
</div>

{{-- Tabel Produk --}}
<div class="bg-white rounded-2xl border border-[#F0E9DF] overflow-hidden">
    <table class="w-full text-sm" id="products-table">
        <thead class="bg-[#FAF6F1] border-b border-[#F0E9DF]">
            <tr>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">Produk</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase hidden md:table-cell">Kategori</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">Harga</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">Stok</th>
                <th class="text-left px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">Status</th>
                <th class="text-right px-5 py-3.5 text-xs font-bold text-gray-400 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody id="products-tbody" class="divide-y divide-[#FAF6F1]">
            @forelse($products as $product)
            <tr class="product-row hover:bg-[#FAF6F1] transition-colors"
                data-name="{{ strtolower($product->name) }}"
                data-category="{{ $product->category_id }}">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl overflow-hidden bg-[#FAF6F1] flex-shrink-0 border border-[#F0E9DF]">
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                                 class="w-full h-full object-cover">
                        </div>
                        <div>
                            <p class="font-semibold text-[#0D0D0D] text-sm">{{ $product->name }}</p>
                            @if($product->is_featured)
                            <span class="text-[10px] text-amber-500 font-medium">Unggulan</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 hidden md:table-cell">
                    <span class="text-xs font-medium bg-[#FAF6F1] text-[#E8591A] px-2.5 py-1 rounded-full border border-[#F0E9DF]">
                        {{ $product->category->name ?? '-' }}
                    </span>
                </td>
                <td class="px-5 py-4 font-bold text-[#0D0D0D] text-sm">{{ $product->formatted_price }}</td>
                <td class="px-5 py-4">
                    <span class="font-semibold text-sm {{ $product->stock <= 5 ? 'text-red-500' : 'text-gray-700' }}">
                        {{ $product->stock }}
                    </span>
                </td>
                <td class="px-5 py-4">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full
                                 {{ $product->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $product->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-5 py-4 text-right">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.products.edit', $product) }}"
                           class="text-xs bg-blue-50 hover:bg-blue-100 text-blue-600 px-3 py-1.5 rounded-xl transition-colors font-medium">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-xs bg-red-50 hover:bg-red-100 text-red-600 px-3 py-1.5 rounded-xl transition-colors font-medium">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-16 text-center text-gray-400">
                    <p class="text-3xl mb-2"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></p>
                    <p class="text-sm">Belum ada produk.</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Empty search state --}}
    <div id="no-product-results" class="hidden px-5 py-16 text-center text-gray-400">
        <p class="text-3xl mb-2"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/></svg></p>
        <p class="text-sm">Produk tidak ditemukan</p>
    </div>
</div>

@push('scripts')
<script>
var activeCategory = 'all';
var searchTerm = '';

// Search otomatis
document.getElementById('product-search').addEventListener('input', function() {
    searchTerm = this.value.toLowerCase().trim();
    filterProducts();
});

// Filter kategori
function filterCategory(catId) {
    activeCategory = catId;

    document.querySelectorAll('.cat-filter-btn').forEach(function(btn) {

        if (btn.dataset.cat === catId) {
            btn.style.backgroundColor = '#E8591A';
            btn.style.color = '#FFFFFF';
        } else {
            btn.style.backgroundColor = '';
            btn.style.color = '';
        }

    });

    filterProducts();
}

function filterProducts() {
    var rows = document.querySelectorAll('.product-row');
    var visibleCount = 0;

    rows.forEach(function(row) {
        var nameMatch = !searchTerm || row.dataset.name.includes(searchTerm);
        var catMatch  = activeCategory === 'all' || row.dataset.category === activeCategory;

        if (nameMatch && catMatch) {
            row.style.display = '';
            visibleCount++;
        } else {
            row.style.display = 'none';
        }
    });

    var noResults = document.getElementById('no-product-results');
    var tbody     = document.getElementById('products-tbody');
    if (noResults) noResults.classList.toggle('hidden', visibleCount > 0);
    if (tbody) tbody.classList.toggle('hidden', visibleCount === 0);
    var countEl = document.getElementById('visible-count');
    if (countEl) countEl.textContent = visibleCount;
}
</script>
@endpush
@endsection