{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/categories/index.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Kategori')
@section('subtitle', 'Kelola kategori produk')
 
@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-gray-500">{{ $categories->count() }} kategori</p>
    <a href="{{ route('admin.categories.create') }}"
       class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10] text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
        + Tambah Kategori
    </a>
</div>
 
<div class="bg-white rounded-[20px] border border-[#F0E9DF] overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-[#FAF6F1] border-b border-[#F0E9DF]">
            <tr>
                <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Nama</th>
                <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Slug</th>
                <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Produk</th>
                <th class="text-right px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#FAF6F1]">
            @forelse($categories as $cat)
            <tr class="hover:bg-[#FAF6F1] transition-colors group">
                <td class="px-6 py-4 font-semibold text-[#0D0D0D]">{{ $cat->name }}</td>
                <td class="px-6 py-4 text-gray-400 text-xs font-mono">{{ $cat->slug }}</td>
                <td class="px-6 py-4">
                    <span class="bg-[#FAF6F1] text-[#E8591A] text-xs font-medium px-2.5 py-1 rounded-full border border-[#F0E9DF]">
                        {{ $cat->products_count }} produk
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2 opacity-70 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('admin.categories.edit', $cat) }}"
                           class="text-xs bg-gray-50 hover:bg-blue-50 hover:text-blue-600 text-gray-500
                                  border border-gray-100 px-3 py-1.5 rounded-xl transition-colors font-medium">
                            Edit
                        </a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST"
                              onsubmit="return confirm('Hapus kategori \'{{ addslashes($cat->name) }}\'?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="text-xs bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 px-3 py-1.5 rounded-xl transition-colors font-medium">
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-12 text-center text-gray-400">
                    Belum ada kategori.
                    <a href="{{ route('admin.categories.create') }}" class="text-[#E8591A] ml-1 hover:underline">Tambah sekarang</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection