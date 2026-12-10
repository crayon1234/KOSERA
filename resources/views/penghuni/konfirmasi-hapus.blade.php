@extends('layouts.app')

@section('title', 'Hapus Penghuni – ' . $penghuni->nama . ' – KOSERA')

@section('content')
<div class="min-h-screen bg-gray-100 py-10 px-4 sm:px-6 flex items-start justify-center">

    <div class="w-full max-w-lg">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-base text-gray-500 mb-6 flex-wrap">
            <a href="{{ route('pemilik.dashboard') }}" class="hover:text-primary-600 transition-colors font-medium flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Dashboard
            </a>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-red-600 font-semibold">Hapus Penghuni</span>
        </nav>

        {{-- Card Konfirmasi --}}
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">

            {{-- Header merah --}}
            <div class="bg-red-600 px-8 py-7">
                <div class="flex items-center gap-4">
                    <div class="bg-white/20 rounded-2xl p-3">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-extrabold text-white leading-tight">Hapus Penghuni?</h1>
                        <p class="text-red-100 text-base mt-1">Tindakan ini tidak bisa dibatalkan.</p>
                    </div>
                </div>
            </div>

            <div class="px-8 py-10 flex flex-col gap-6">

                {{-- Data penghuni yang akan dihapus --}}
                <div class="bg-red-50 border-2 border-red-300 rounded-2xl overflow-hidden">
                    <div class="bg-red-100 px-5 py-3 border-b border-red-200">
                        <p class="text-red-800 text-base font-bold uppercase tracking-wide">
                            Data yang akan dihapus:
                        </p>
                    </div>
                    <div class="px-5 py-4 flex flex-col gap-3">
                        @php
                            $infoRows = [
                                ['label' => 'Nama Penghuni', 'value' => $penghuni->nama],
                                ['label' => 'Nomor Kamar',   'value' => $penghuni->nomor_kamar],
                                ['label' => 'Harga Sewa',    'value' => 'Rp ' . number_format($penghuni->harga, 0, ',', '.') . '/bulan'],
                                ['label' => 'Jatuh Tempo',   'value' => $penghuni->jatuh_tempo->locale('id')->translatedFormat('d F Y')],
                                ['label' => 'Tanggal Masuk', 'value' => $penghuni->tgl_masuk->locale('id')->translatedFormat('d F Y')],
                            ];
                        @endphp
                        @foreach($infoRows as $row)
                        <div class="flex items-baseline gap-3">
                            <span class="text-red-600 text-sm font-semibold w-36 shrink-0">{{ $row['label'] }}</span>
                            <span class="text-gray-900 text-lg font-bold">{{ $row['value'] }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Peringatan keras --}}
                <div class="bg-yellow-50 border-2 border-yellow-400 rounded-2xl px-5 py-4 flex items-start gap-3">
                    <svg class="w-7 h-7 text-yellow-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <p class="text-yellow-800 text-base font-semibold leading-snug">
                        Setelah dihapus, <strong>semua data penghuni ini akan hilang permanen</strong>
                        dan kamar <strong>{{ $penghuni->nomor_kamar }}</strong> akan dikosongkan.
                    </p>
                </div>

                {{-- Tombol Aksi --}}
                <div class="flex flex-col gap-3">

                    {{-- Tombol HAPUS — merah besar --}}
                    <form action="{{ route('pemilik.penghuni.destroy', $penghuni->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-4 bg-red-600 hover:bg-red-700 active:bg-red-800 active:scale-[0.98]
                                   text-white font-black text-2xl py-6 px-8 rounded-2xl shadow-lg border-b-4 border-red-800 transition-all duration-200 select-none cursor-pointer">
                            <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Ya, Hapus Sekarang
                        </button>
                    </form>

                    {{-- Tombol Batal — abu-abu besar --}}
                    <a href="{{ route('pemilik.dashboard') }}"
                       class="w-full flex items-center justify-center gap-3 bg-white hover:bg-gray-50 text-gray-600 hover:text-gray-800
                              font-bold text-xl py-5 px-8 rounded-2xl border-2 border-gray-300 hover:border-gray-400 transition-all duration-200 select-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Tidak Jadi, Kembali
                    </a>

                </div>

            </div>
        </div>
    </div>
</div>
@endsection
