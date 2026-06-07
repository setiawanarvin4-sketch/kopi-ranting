{{-- ═══════════════════════════════════════════════════════
     FILE: resources/views/admin/products/edit.blade.php
═══════════════════════════════════════════════════════ --}}
@extends('layouts.admin')
@section('title', 'Edit Produk')
@section('subtitle', 'Perbarui: ' . $product->name)

@section('content')
<div class="max-w-3xl">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="{{ route('admin.products.index') }}"
           class="hover:text-[#E8591A] transition-colors">
            Produk
        </a>

        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 5l7 7-7 7"/>
        </svg>

        <span class="text-[#0D0D0D] font-medium truncate max-w-xs">
            {{ $product->name }}
        </span>
    </nav>

    <div class="acard">

        {{-- FORM UPDATE --}}
        <form action="{{ route('admin.products.update', $product) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            @include('admin.products._form', ['product' => $product])

            <div class="flex items-center gap-3 pt-5 border-t border-[#F0E9DF] mt-6">

                {{-- Tombol Update --}}
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-[#E8591A] hover:bg-[#C44A10] text-white font-bold text-sm px-7 py-3 rounded-2xl transition-colors">

                    <svg class="w-4 h-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>

                    Update Produk
                </button>

                {{-- Tombol Batal --}}
                <a href="{{ route('admin.products.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700 font-medium px-4 py-3">
                    Batal
                </a>

                {{-- Tombol Hapus --}}
                <div class="ml-auto">
                    <button type="button"
                            onclick="document.getElementById('delete-form').submit()"
                            class="text-sm text-red-500 hover:text-red-700 font-medium flex items-center gap-1.5">

                        <svg class="w-4 h-4"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>

                        Hapus Produk
                    </button>
                </div>

            </div>
        </form>

        {{-- FORM DELETE TERPISAH --}}
        <form id="delete-form"
              action="{{ route('admin.products.destroy', $product) }}"
              method="POST"
              onsubmit="return confirm('Hapus produk ini?')">

            @csrf
            @method('DELETE')

        </form>

    </div>
</div>
@endsection