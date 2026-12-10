@extends('layouts.app')

@section('title', 'Tambah Penghuni Baru – KOSERA')

@section('content')
<div class="min-h-screen bg-gray-100 py-10 px-4 sm:px-6">

    {{-- Breadcrumb --}}
    <div class="max-w-2xl mx-auto mb-6">
        <nav class="flex items-center gap-2 text-base text-gray-500">
            <a href="{{ route('pemilik.dashboard') }}" class="hover:text-primary-600 transition-colors font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-700 font-semibold">Tambah Penghuni Baru</span>
        </nav>
    </div>

    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">

        {{-- Header --}}
        <div class="bg-primary-600 px-8 py-7">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 rounded-2xl p-3">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-extrabold text-white">Tambah Penghuni Baru</h1>
                    <p class="text-primary-100 text-base mt-1">Isi semua data di bawah dengan lengkap.</p>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="px-8 py-10">
            <form action="{{ route('pemilik.penghuni.store') }}" method="POST" novalidate class="flex flex-col gap-8">
                @csrf

                @include('penghuni._form-fields')

                <hr class="border-gray-100">

                <div class="flex flex-col gap-3">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-4 bg-primary-600 hover:bg-primary-700 active:bg-primary-800 active:scale-[0.98]
                               text-white font-black text-2xl py-6 px-8 rounded-2xl shadow-lg border-b-4 border-primary-800 transition-all duration-200 select-none cursor-pointer">
                        <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Simpan Data Penghuni
                    </button>
                    <a href="{{ route('pemilik.dashboard') }}"
                       class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-500 font-semibold text-lg py-4 px-8 rounded-2xl border-2 border-gray-200 transition-all duration-200 select-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Dashboard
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
