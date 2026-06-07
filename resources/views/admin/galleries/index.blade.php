{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/galleries/index.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Galeri')
@section('subtitle', 'Kelola foto dokumentasi cafe')
 
@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-gray-500">{{ $galleries->total() }} foto</p>
    <a href="{{ route('admin.galleries.create') }}"
       class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10] text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Foto
    </a>
</div>
 
{{-- Grid view --}}
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 mb-6">
    @forelse($galleries as $gallery)
    <div class="group relative bg-white rounded-2xl overflow-hidden border border-[#F0E9DF] hover:shadow-lg transition-all duration-300">
        <div class="aspect-square overflow-hidden bg-[#FAF6F1]">
            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        </div>
        <div class="p-3">
            <p class="font-medium text-[#0D0D0D] text-sm truncate">{{ $gallery->title }}</p>
            <div class="flex items-center justify-between mt-2">
                <span class="inline-flex items-center gap-1 text-xs font-medium px-2 py-0.5 rounded-full
                             {{ $gallery->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                    <span class="w-1.5 h-1.5 rounded-full {{ $gallery->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                    {{ $gallery->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
                <div class="flex gap-1">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}"
                       class="text-[10px] bg-gray-50 hover:bg-blue-50 hover:text-blue-600 text-gray-500 border border-gray-100 px-2 py-1 rounded-lg transition-colors font-medium">
                        Edit
                    </a>
                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST"
                          onsubmit="return confirm('Hapus foto ini?')">
                        @csrf @method('DELETE')
                        <button class="text-[10px] bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 px-2 py-1 rounded-lg transition-colors font-medium">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-4 py-16 text-center text-gray-400">
        <p class="text-4xl mb-3"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></p>
        <p class="font-medium text-gray-500">Belum ada foto galeri</p>
        <a href="{{ route('admin.galleries.create') }}" class="text-[#E8591A] text-sm hover:underline mt-2 inline-block">+ Tambah foto pertama</a>
    </div>
    @endforelse
</div>
 
@if($galleries->hasPages())
<div class="mt-4">{{ $galleries->links() }}</div>
@endif
@endsection