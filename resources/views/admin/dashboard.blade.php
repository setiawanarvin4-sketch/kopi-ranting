{{-- FILE: resources/views/admin/dashboard.blade.php --}}
@extends('layouts.admin')
@section('title', 'Dashboard')
@section('subtitle', 'Selamat datang kembali, ' . auth()->user()->name . '!')

@section('content')

{{-- ── Stat Cards ── --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @foreach([
        ['label'=>'Total Produk',  'value'=>$stats['products'],   'icon'=>'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'bg'=>'bg-orange-50',  'text'=>'text-[#E8591A]', 'note'=>'Produk aktif'],
        ['label'=>'Kategori',      'value'=>$stats['categories'], 'icon'=>'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z', 'bg'=>'bg-blue-50',   'text'=>'text-blue-600',  'note'=>'Tersedia'],
        ['label'=>'Promo Aktif',   'value'=>$stats['promos'],     'icon'=>'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z', 'bg'=>'bg-green-50',  'text'=>'text-green-600', 'note'=>'Berjalan'],
        ['label'=>'Foto Galeri',   'value'=>$stats['galleries'],  'icon'=>'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z', 'bg'=>'bg-purple-50', 'text'=>'text-purple-600','note'=>'Foto aktif'],
    ] as $card)
    <div class="acard relative overflow-hidden group hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5">
        <div class="absolute -right-4 -top-4 w-24 h-24 {{ $card['bg'] }} rounded-full opacity-60 group-hover:scale-125 transition-transform duration-500"></div>
        <div class="relative">
            <div class="w-11 h-11 {{ $card['bg'] }} rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-5 h-5 {{ $card['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
                </svg>
            </div>
            <p class="font-black text-3xl text-[#0D0D0D] mb-1">{{ $card['value'] }}</p>
            <p class="text-gray-400 text-xs font-medium mb-3">{{ $card['label'] }}</p>
            <div class="flex items-center gap-1.5 text-xs {{ $card['text'] }} font-medium">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/>
                </svg>
                {{ $card['note'] }}
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- ── Main Grid ── --}}
<div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

    {{-- Produk Terbaru --}}
    <div class="xl:col-span-2 bg-white rounded-[20px] border border-[#F0E9DF] overflow-hidden">
        <div class="flex items-center justify-between px-6 py-5 border-b border-[#F0E9DF]">
            <div>
                <h2 class="font-bold text-[#0D0D0D]">Produk Terbaru</h2>
                <p class="text-gray-400 text-xs mt-0.5">{{ $stats['products'] }} produk aktif</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.products.index') }}"
                   class="text-xs font-bold text-[#E8591A] hover:underline flex items-center gap-1">
                    Lihat Semua
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#FAF6F1] border-b border-[#F0E9DF]">
                    <tr>
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Produk</th>
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Kategori</th>
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Harga</th>
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Stok</th>
                        <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                        <th class="text-right px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#FAF6F1]">
                    @forelse($latestProducts as $product)
                    <tr class="hover:bg-[#FAF6F1] transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-xl overflow-hidden bg-[#FAF6F1] flex-shrink-0 border border-[#F0E9DF]">
                                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                </div>
                                <div>
                                    <p class="font-semibold text-[#0D0D0D] text-sm">{{ $product->name }}</p>
                                    @if($product->is_featured)
                                    <span class="text-[10px] text-amber-500 font-medium">⭐ Unggulan</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-block whitespace-nowrap text-xs font-medium bg-[#FAF6F1] text-[#E8591A] px-2.5 py-1 rounded-full border border-[#F0E9DF]">
                                {{ $product->category->name ?? '—' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-[#0D0D0D] text-sm">{{ $product->formatted_price }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-semibold text-sm {{ $product->stock <= 5 ? 'text-red-500' : 'text-gray-700' }}">
                                {{ $product->stock }}
                            </span>
                            @if($product->stock <= 5 && $product->stock > 0)
                            <span class="text-[10px] text-red-400 block">Menipis!</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full
                                         {{ $product->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $product->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="text-xs bg-gray-50 hover:bg-blue-50 hover:text-blue-600 text-gray-500
                                      border border-gray-100 px-3 py-1.5 rounded-xl transition-colors font-medium">
                                Edit
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400">
                            <p class="text-3xl mb-2"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg></p>
                            <p class="text-sm">Belum ada produk.</p>
                            <a href="{{ route('admin.products.create') }}" class="text-[#E8591A] text-sm font-medium hover:underline mt-1 inline-block">
                                Tambah produk pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Right sidebar --}}
    <div class="space-y-5">

        {{-- Quick Actions --}}
        <div class="acard">
            <h3 class="font-bold text-[#0D0D0D] text-sm mb-4"><svg class="w-4 h-4 inline text-amber-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg> Aksi Cepat</h3>
            <div class="space-y-2">
                @foreach([
                    ['route'=>'admin.products.create',   'label'=>'+ Tambah Produk',   'bg'=>'bg-[#E8591A]/10 text-[#E8591A]'],
                    ['route'=>'admin.categories.create', 'label'=>'+ Tambah Kategori', 'bg'=>'bg-blue-50 text-blue-600'],
                    ['route'=>'admin.promos.create',     'label'=>'+ Tambah Promo',    'bg'=>'bg-green-50 text-green-600'],
                    ['route'=>'admin.galleries.create',  'label'=>'+ Tambah Galeri',   'bg'=>'bg-purple-50 text-purple-600'],
                ] as $action)
                <a href="{{ route($action['route']) }}"
                   class="flex items-center gap-3 p-3.5 rounded-2xl {{ $action['bg'] }}
                          hover:shadow-sm transition-all duration-200 text-sm font-semibold">
                    {{ $action['label'] }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- Stok Menipis --}}
        <div class="acard">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-[#0D0D0D] text-sm"><svg class="w-4 h-4 inline text-red-500"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg> Stok Menipis</h3>
                <span class="text-xs text-gray-400">Stok ≤ 5</span>
            </div>
            @php $lowStock = \App\Models\Product::where('stock','<=',5)->where('is_active',true)->take(5)->get(); @endphp
            @forelse($lowStock as $item)
            <div class="flex items-center justify-between py-2.5 border-b border-[#F0E9DF] last:border-0">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-8 h-8 rounded-xl overflow-hidden bg-[#FAF6F1] flex-shrink-0">
                        <img src="{{ $item->image_url }}" alt="" class="w-full h-full object-cover">
                    </div>
                    <p class="text-sm font-medium text-[#0D0D0D] truncate">{{ $item->name }}</p>
                </div>
                <span class="text-xs font-bold ml-2 px-2 py-1 rounded-full flex-shrink-0
                             {{ $item->stock == 0 ? 'bg-red-100 text-red-600' : 'bg-amber-100 text-amber-700' }}">
                    {{ $item->stock == 0 ? 'Habis' : $item->stock }}
                </span>
            </div>
            @empty
            <div class="text-center py-6 text-gray-400">
                <p class="text-2xl mb-1"><svg class="w-4 h-4 inline text-green-600"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg></p>
                <p class="text-xs">Semua stok aman!</p>
            </div>
            @endforelse
        </div>

        {{-- Info Server --}}
        <div class="rounded-3xl bg-gradient-to-br from-[#0D0D0D] to-[#1A1A1A] p-6">
            <p class="text-[10px] font-bold uppercase tracking-wider text-white/25 mb-4">Info Server</p>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <span class="text-white/40">Status</span>
                    <span class="font-medium text-green-400 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-pulse"></span>Online
                    </span>
                </div>
                <div class="flex justify-between">
                    <span class="text-white/40">Laravel</span>
                    <span class="font-medium text-white/70">v{{ app()->version() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-white/40">PHP</span>
                    <span class="font-medium text-white/70">v{{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</span>
                </div>
            </div>
            <a href="{{ route('home') }}" target="_blank"
               class="mt-5 flex items-center justify-center gap-2 w-full
                      bg-[#E8591A] hover:bg-[#C44A10] text-white text-xs font-bold
                      py-3 rounded-2xl transition-colors shadow-lg shadow-[#E8591A]/20">
                Buka Website →
            </a>
        </div>
    </div>
</div>
@endsection