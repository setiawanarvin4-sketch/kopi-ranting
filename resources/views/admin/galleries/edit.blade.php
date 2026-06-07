{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/galleries/edit.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Edit Foto')
 
@section('content')
<div class="max-w-lg">
    <div class="acard">
        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf @method('PUT')
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Judul Foto <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required
                       class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm transition-colors
                              focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A]">
                @error('title') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Saat Ini</label>
                <div class="w-full h-40 rounded-2xl overflow-hidden bg-[#FAF6F1] border border-[#F0E9DF] mb-3">
                    <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
                </div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Ganti Foto (opsional)</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full border-2 border-gray-200 rounded-2xl px-4 py-2.5 text-sm text-gray-600
                              file:mr-4 file:py-1 file:px-4 file:rounded-full file:border-0 file:text-sm
                              file:font-medium file:bg-[#E8591A] file:text-white hover:file:bg-[#C44A10] transition-colors">
            </div>
 
            <label class="flex items-center gap-3 cursor-pointer">
                <div class="relative flex-shrink-0">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer"
                           {{ old('is_active', $gallery->is_active) ? 'checked' : '' }}>
                    <div class="w-10 h-5 bg-gray-200 peer-checked:bg-green-500 rounded-full transition-colors"></div>
                    <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                </div>
                <span class="text-sm font-medium text-gray-700">Tampilkan di halaman galeri</span>
            </label>
 
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm px-6 py-2.5 rounded-2xl transition-colors">
                    Update
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection