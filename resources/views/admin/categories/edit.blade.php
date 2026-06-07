{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/categories/edit.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Edit Kategori')
 
@section('content')
<div class="max-w-lg">
    <div class="acard">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="space-y-5">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full border-2 rounded-2xl px-4 py-2.5 text-sm transition-colors
                              focus:outline-none focus:ring-2 focus:ring-[#E8591A]/30 focus:border-[#E8591A]
                              {{ $errors->has('name') ? 'border-red-400' : 'border-gray-200' }}">
                @error('name') <p class="text-red-500 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm px-6 py-2.5 rounded-2xl transition-colors">
                    Update
                </button>
                <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-2.5">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection