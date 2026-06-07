{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/galleries/create.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Tambah Foto')
 
@section('content')
<div class="max-w-lg">
    <div class="acard">
        <form action="{{ route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Judul Foto <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Contoh: Suasana Cafe Kopi Ranting" required
                       class="w-full border-2 rounded-2xl px-4 py-2.5 text-sm transition-colors
                              focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A]
                              {{ $errors->has('title') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                @error('title') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
 
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">
                    Upload Foto <span class="text-red-500">*</span>
                </label>
                <label for="gallery_image"
                       class="group flex flex-col items-center justify-center w-full h-40
                              border-2 border-dashed border-gray-200 rounded-2xl cursor-pointer
                              hover:border-[#E8591A] hover:bg-orange-50/30 transition-all">
                    <div class="flex flex-col items-center gap-2 text-gray-400 group-hover:text-[#E8591A] transition-colors">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="text-sm font-medium">Klik untuk upload foto</p>
                        <p class="text-xs" id="gallery-file-name">JPG, PNG, WebP · Maks 4MB</p>
                    </div>
                    <input type="file" id="gallery_image" name="image" accept="image/*" required
                           class="hidden"
                           onchange="document.getElementById('gallery-file-name').textContent = this.files[0]?.name || 'JPG, PNG · Maks 4MB'">
                </label>
                @error('image') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
 
            <label class="flex items-center gap-3 cursor-pointer">
                <div class="relative flex-shrink-0">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="sr-only peer" checked>
                    <div class="w-10 h-5 bg-gray-200 peer-checked:bg-green-500 rounded-full transition-colors"></div>
                    <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-white rounded-full shadow transition-transform peer-checked:translate-x-5"></div>
                </div>
                <span class="text-sm font-medium text-gray-700">Tampilkan di halaman galeri</span>
            </label>
 
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm px-6 py-2.5 rounded-2xl transition-colors">
                    Upload Foto
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection