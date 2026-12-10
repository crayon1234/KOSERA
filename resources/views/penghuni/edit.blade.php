@extends('layouts.app')

@section('title', 'Edit Data Penghuni – ' . $penghuni->nama . ' – KOSERA')

@section('content')
<div class="min-h-screen bg-gray-100 py-10 px-4 sm:px-6">

    {{-- Breadcrumb --}}
    <div class="max-w-2xl mx-auto mb-6">
        <nav class="flex items-center gap-2 text-base text-gray-500 flex-wrap">
            <a href="{{ route('pemilik.dashboard') }}" class="hover:text-primary-600 transition-colors font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-700 font-semibold">Edit Penghuni</span>
        </nav>
    </div>

    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">

        {{-- Header --}}
        <div class="bg-primary-600 px-8 py-7">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 rounded-2xl p-3">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-extrabold text-white leading-tight">Edit Data Penghuni</h1>
                    <p class="text-primary-100 text-base mt-1">
                        Kamar <strong class="text-white">{{ $penghuni->nomor_kamar }}</strong>
                        — {{ $penghuni->nama }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Peringatan (data lama) --}}
        <div class="mx-8 mt-8 bg-amber-50 border-2 border-amber-400 rounded-2xl px-5 py-4 flex items-start gap-3">
            <svg class="w-6 h-6 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <p class="text-amber-800 text-base font-medium leading-snug">
                Anda sedang mengubah data penghuni. Pastikan data yang diubah sudah benar sebelum menekan <strong>Simpan Perubahan</strong>.
            </p>
        </div>

        {{-- Form --}}
        <div class="px-8 py-8">
            <form action="{{ route('pemilik.penghuni.update', $penghuni->id) }}" method="POST" novalidate class="flex flex-col gap-8">
                @csrf
                @method('PUT')

                @include('penghuni._form-fields')

                <hr class="border-gray-100">

                <div class="flex flex-col gap-3">
                    {{-- Tombol Simpan --}}
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-4 bg-primary-600 hover:bg-primary-700 active:bg-primary-800 active:scale-[0.98]
                               text-white font-black text-2xl py-6 px-8 rounded-2xl shadow-lg border-b-4 border-primary-800 transition-all duration-200 select-none cursor-pointer">
                        <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                        </svg>
                        Simpan Perubahan
                    </button>

                    {{-- Tombol Hapus --}}
                    <a href="{{ route('pemilik.penghuni.confirm-delete', $penghuni->id) }}"
                       class="w-full flex items-center justify-center gap-2 bg-white hover:bg-red-50 text-red-500 hover:text-red-600 font-bold text-lg py-4 px-8 rounded-2xl border-2 border-red-300 hover:border-red-400 transition-all duration-200 select-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Hapus Penghuni Ini
                    </a>

                    {{-- Tombol Batal --}}
                    <a href="{{ route('pemilik.dashboard') }}"
                       class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-500 font-semibold text-lg py-4 px-8 rounded-2xl border-2 border-gray-200 transition-all duration-200 select-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Batalkan, Kembali
                    </a>
                </div>

                <p class="text-center text-gray-400 text-sm">
                    Kolom bertanda <span class="text-red-500 font-bold text-base">*</span> wajib diisi.
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
