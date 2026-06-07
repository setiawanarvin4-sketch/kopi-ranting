{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/products/create.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Tambah Produk')
@section('subtitle', 'Tambah produk baru ke menu')
 
@section('content')
<div class="max-w-3xl">
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('admin.products.index') }}" class="hover:text-[#E8591A] transition-colors">Produk</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-[#0D0D0D] font-medium">Tambah Produk</span>
    </nav>
 
    <div class="acard">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.products._form', ['product' => null])
            <div class="flex items-center gap-3 pt-5 border-t border-[#F0E9DF] mt-6">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm px-7 py-3 rounded-2xl transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Produk
                </button>
                <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-3">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection