{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/promos/index.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Promo')
@section('subtitle', 'Kelola promo dan penawaran')
 
@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-gray-500">{{ $promos->total() }} promo</p>
    <a href="{{ route('admin.promos.create') }}"
       class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10] text-white font-semibold text-sm px-5 py-2.5 rounded-xl transition-colors">
        + Tambah Promo
    </a>
</div>
 
<div class="bg-white rounded-[20px] border border-[#F0E9DF] overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-[#FAF6F1] border-b border-[#F0E9DF]">
            <tr>
                <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Promo</th>
                <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Label</th>
                <th class="text-left px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Status</th>
                <th class="text-right px-6 py-3.5 text-xs font-bold text-gray-400 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#FAF6F1]">
            @forelse($promos as $promo)
            <tr class="hover:bg-[#FAF6F1] transition-colors group">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if($promo->image)
                        <div class="w-12 h-10 rounded-xl overflow-hidden bg-[#FAF6F1] flex-shrink-0">
                            <img src="{{ $promo->image_url }}" alt="{{ $promo->title }}" class="w-full h-full object-cover">
                        </div>
                        @else
                        <div class="w-12 h-10 rounded-xl bg-[#FAF6F1] flex items-center justify-center flex-shrink-0 text-lg"><svg class="w-4 h-4 inline"  fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/></svg></div>
                        @endif
                        <div>
                            <p class="font-semibold text-[#0D0D0D]">{{ $promo->title }}</p>
                            @if($promo->description)
                            <p class="text-xs text-gray-400 truncate max-w-xs">{{ $promo->description }}</p>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    @if($promo->discount_label)
                    <span class="text-xs font-bold bg-[#E8591A] text-white px-2.5 py-1 rounded-full">{{ $promo->discount_label }}</span>
                    @else <span class="text-gray-400 text-xs">—</span> @endif
                </td>
                <td class="px-6 py-4">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full
                                 {{ $promo->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        <span class="w-1.5 h-1.5 rounded-full {{ $promo->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
                        {{ $promo->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2 opacity-70 group-hover:opacity-100 transition-opacity">
                        <a href="{{ route('admin.promos.edit', $promo) }}"
                           class="text-xs bg-gray-50 hover:bg-blue-50 hover:text-blue-600 text-gray-500 border border-gray-100 px-3 py-1.5 rounded-xl transition-colors font-medium">Edit</a>
                        <form action="{{ route('admin.promos.destroy', $promo) }}" method="POST"
                              onsubmit="return confirm('Hapus promo ini?')">
                            @csrf @method('DELETE')
                            <button class="text-xs bg-red-50 hover:bg-red-100 text-red-600 border border-red-100 px-3 py-1.5 rounded-xl transition-colors font-medium">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Belum ada promo.</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($promos->hasPages())
    <div class="px-6 py-4 border-t border-[#F0E9DF]">{{ $promos->links() }}</div>
    @endif
</div>
@endsection