@use('Illuminate\Support\Facades\Auth')
@extends('layouts.app')

@section('title', 'Dashboard Pemilik – KOSERA')

@section('content')

{{-- ======================== HEADER ======================== --}}
<div class="bg-white border-b-4 border-primary-600">
    <div class="max-w-5xl mx-auto px-4 sm:px-8 py-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-gray-500 text-lg font-medium">Selamat datang kembali,</p>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mt-1">
                    {{ Auth::guard('pemilik')->user()->nama ?? 'Pemilik Kos' }} 👋
                </h1>
                <p class="text-gray-400 text-base mt-1">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
                </p>
            </div>
            <a href="{{ route('pemilik.penghuni.create') }}"
               class="inline-flex items-center justify-center gap-3 bg-primary-600 hover:bg-primary-700 text-white font-bold text-lg px-6 py-4 rounded-2xl shadow-lg transition-colors duration-200 active:scale-95">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Penghuni
            </a>
        </div>
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 sm:px-8 py-10">

    {{-- =============== KARTU RINGKASAN ================ --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">

        <div class="bg-primary-600 text-white rounded-2xl p-6 flex items-center gap-4 shadow-lg">
            <div class="bg-white/20 rounded-xl p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <div>
                <div class="text-4xl font-black leading-none">{{ $totalKamar }}</div>
                <div class="text-primary-100 text-base font-semibold mt-1">Total Kamar</div>
            </div>
        </div>

        <div class="bg-green-600 text-white rounded-2xl p-6 flex items-center gap-4 shadow-lg">
            <div class="bg-white/20 rounded-xl p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-4xl font-black leading-none">{{ $totalLunas }}</div>
                <div class="text-green-100 text-base font-semibold mt-1">Sudah Lunas</div>
            </div>
        </div>

        <div class="bg-red-600 text-white rounded-2xl p-6 flex items-center gap-4 shadow-lg">
            <div class="bg-white/20 rounded-xl p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <div class="text-4xl font-black leading-none">{{ $totalNunggak }}</div>
                <div class="text-red-100 text-base font-semibold mt-1">Belum Bayar</div>
            </div>
        </div>

        <div class="bg-yellow-500 text-white rounded-2xl p-6 flex items-center gap-4 shadow-lg">
            <div class="bg-white/20 rounded-xl p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <div>
                <div class="text-xl font-black leading-none">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                <div class="text-yellow-100 text-base font-semibold mt-1">Pemasukan Bulan Ini</div>
            </div>
        </div>

    </div>

    {{-- =============== HEADER TABEL ================ --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900">
            Status Pembayaran Kamar
        </h2>
        <span class="bg-gray-100 text-gray-600 text-base font-semibold px-4 py-2 rounded-full">
            {{ $totalKamar }} Kamar
        </span>
    </div>

    {{-- =============== GRID KARTU KAMAR ================ --}}
    @if ($kamar->isEmpty())
        <div class="bg-white rounded-2xl border-2 border-dashed border-gray-200 p-12 text-center">
            <p class="text-gray-500 text-lg font-semibold mb-4">Belum ada data penghuni kamar.</p>
            <a href="{{ route('pemilik.penghuni.create') }}"
               class="inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-bold px-6 py-3 rounded-xl transition-colors">
                + Tambah Penghuni Pertama
            </a>
        </div>
    @else
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

        @foreach ($kamar as $item)

            @if ($item->status_bayar == 'lunas')
            {{-- ═══════════════════ KARTU LUNAS ═══════════════════ --}}
            <div class="bg-green-50 border-4 border-green-500 rounded-2xl p-6 shadow-md flex flex-col gap-4">

                {{-- Header --}}
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-gray-500 text-sm font-semibold uppercase tracking-widest">
                            Kamar {{ $item->nomor_kamar }}
                        </span>
                        <h3 class="text-2xl font-extrabold text-gray-900 mt-1 leading-tight">
                            {{ $item->nama }}
                        </h3>
                    </div>
                    <span class="inline-flex items-center gap-1.5 bg-green-600 text-white text-sm font-bold px-3 py-1.5 rounded-xl shadow shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        LUNAS
                    </span>
                </div>

                {{-- Jatuh tempo --}}
                <div class="bg-green-100 border border-green-300 rounded-xl px-4 py-3 flex items-center gap-3">
                    <svg class="w-6 h-6 text-green-700 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <div>
                        <p class="text-green-700 text-xs font-semibold uppercase tracking-wide">Jatuh Tempo Berikutnya</p>
                        <p class="text-green-900 text-lg font-extrabold">{{ $item->jatuh_tempo_format }}</p>
                    </div>
                </div>

                {{-- Harga + aksi --}}
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">Harga Sewa</p>
                        <p class="text-green-700 font-bold text-base">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}/bln
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        {{-- Edit --}}
                        <a href="{{ route('pemilik.penghuni.edit', $item->id) }}"
                           class="inline-flex items-center gap-1.5 border-2 border-primary-500 text-primary-600 hover:bg-primary-600 hover:text-white font-bold text-sm px-3 py-2.5 rounded-xl transition-colors duration-200"
                           title="Edit data penghuni">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </a>
                        {{-- Hapus --}}
                        <a href="{{ route('pemilik.penghuni.confirm-delete', $item->id) }}"
                           class="inline-flex items-center gap-1.5 border-2 border-red-400 text-red-500 hover:bg-red-500 hover:text-white font-bold text-sm px-3 py-2.5 rounded-xl transition-colors duration-200"
                           title="Hapus penghuni">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus
                        </a>
                        {{-- Detail --}}
                        <a href="{{ route('pemilik.kamar.detail', $item->id) }}"
                           class="inline-flex items-center gap-1.5 border-2 border-green-600 text-green-700 hover:bg-green-600 hover:text-white font-bold text-sm px-3 py-2.5 rounded-xl transition-colors duration-200"
                           title="Lihat detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Detail
                        </a>
                    </div>
                </div>

            </div>

            @else
            {{-- ═══════════════════ KARTU NUNGGAK ═══════════════════ --}}
            @php
                $noWa = preg_replace('/^0/', '62', $item->whatsapp);
                $pesanWA = urlencode(
                    "Halo " . $item->nama . ", ini pengingat dari pemilik kos. " .
                    "Pembayaran kamar " . $item->nomor_kamar . " Anda sudah melewati jatuh tempo " .
                    "(" . $item->jatuh_tempo_format . ") selama " . $item->tunggakan_hari . " hari. " .
                    "Mohon segera lakukan pembayaran. Terima kasih 🙏"
                );
                $urlWA = "https://wa.me/" . $noWa . "?text=" . $pesanWA;
            @endphp

            <div class="bg-red-50 border-4 border-red-500 rounded-2xl p-6 shadow-md flex flex-col gap-4">

                {{-- Header --}}
                <div class="flex items-start justify-between">
                    <div>
                        <span class="text-gray-500 text-sm font-semibold uppercase tracking-widest">
                            Kamar {{ $item->nomor_kamar }}
                        </span>
                        <h3 class="text-2xl font-extrabold text-gray-900 mt-1 leading-tight">
                            {{ $item->nama }}
                        </h3>
                    </div>
                    <span class="inline-flex items-center gap-1.5 bg-red-600 text-white text-sm font-bold px-3 py-1.5 rounded-xl shadow shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        NUNGGAK
                    </span>
                </div>

                {{-- Alert nunggak --}}
                <div class="bg-red-100 border-2 border-red-400 rounded-xl px-4 py-3 text-center">
                    <p class="text-red-500 text-xs font-bold uppercase tracking-widest mb-1">⚠️ Perhatian!</p>
                    <p class="text-red-700 text-3xl font-black leading-none">
                        NUNGGAK {{ $item->tunggakan_hari }} HARI!
                    </p>
                    <p class="text-red-500 text-sm font-semibold mt-1">
                        Jatuh tempo: {{ $item->jatuh_tempo_format }}
                    </p>
                </div>

                {{-- Harga + aksi kecil --}}
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-xs text-gray-500 font-medium">Harga Sewa</p>
                        <p class="text-red-700 font-bold text-base">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}/bln
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        {{-- Edit --}}
                        <a href="{{ route('pemilik.penghuni.edit', $item->id) }}"
                           class="inline-flex items-center gap-1.5 border-2 border-primary-500 text-primary-600 hover:bg-primary-600 hover:text-white font-bold text-sm px-3 py-2.5 rounded-xl transition-colors duration-200"
                           title="Edit data penghuni">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            Edit
                        </a>
                        {{-- Hapus --}}
                        <a href="{{ route('pemilik.penghuni.confirm-delete', $item->id) }}"
                           class="inline-flex items-center gap-1.5 border-2 border-gray-400 text-gray-500 hover:bg-gray-500 hover:text-white font-bold text-sm px-3 py-2.5 rounded-xl transition-colors duration-200"
                           title="Hapus penghuni">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Hapus
                        </a>
                        {{-- Detail --}}
                        <a href="{{ route('pemilik.kamar.detail', $item->id) }}"
                           class="inline-flex items-center gap-1.5 border-2 border-gray-400 text-gray-500 hover:bg-gray-100 font-bold text-sm px-3 py-2.5 rounded-xl transition-colors duration-200"
                           title="Lihat detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Detail
                        </a>
                    </div>
                </div>

                {{-- ✅ TOMBOL TANDAI LUNAS --}}
                <form action="{{ route('pemilik.penghuni.lunas', $item->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-3 bg-green-600 hover:bg-green-700 active:bg-green-800 active:scale-[0.98]
                               text-white font-black text-xl py-4 px-6 rounded-2xl shadow-lg border-b-4 border-green-800
                               transition-all duration-200 select-none cursor-pointer">
                        <svg class="w-7 h-7 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Tandai Sudah Lunas
                    </button>
                </form>

                {{-- Tombol WA --}}
                <a href="{{ $urlWA }}" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-4 bg-green-500 hover:bg-green-600 active:scale-95
                          text-white font-black text-xl py-5 px-6 rounded-2xl shadow-xl transition-all duration-150
                          border-b-4 border-green-700 select-none">
                    <svg class="w-8 h-8 shrink-0" viewBox="0 0 32 32" fill="currentColor">
                        <path d="M16.003 2.667C8.639 2.667 2.667 8.638 2.667 16c0 2.354.62 4.661 1.797 6.688L2.667 29.333l6.854-1.77A13.272 13.272 0 0016.003 29.333C23.365 29.333 29.333 23.361 29.333 16S23.365 2.667 16.003 2.667zm5.843 18.01c-.32-.16-1.894-.934-2.188-1.04-.294-.107-.508-.16-.722.16-.214.32-.828 1.04-.975 1.254-.147.213-.294.24-.613.08-.32-.16-1.35-.497-2.572-1.588-.95-.849-1.59-1.896-1.777-2.217-.186-.32-.02-.493.14-.652.144-.143.32-.373.48-.56.16-.186.213-.32.32-.533.107-.213.054-.4-.027-.56-.08-.16-.722-1.74-.988-2.38-.26-.627-.525-.54-.722-.55-.186-.008-.4-.01-.614-.01-.213 0-.56.08-.853.4s-1.12 1.094-1.12 2.668 1.147 3.094 1.307 3.307c.16.213 2.254 3.44 5.463 4.825.764.33 1.36.527 1.824.674.766.244 1.464.21 2.015.127.614-.091 1.893-.773 2.16-1.52.268-.746.268-1.386.187-1.52-.08-.133-.294-.213-.614-.373z"/>
                    </svg>
                    Tagih via WA
                </a>

            </div>

            @endif

        @endforeach

    </div>{{-- END GRID --}}
    @endif

    {{-- Info box --}}
    <div class="mt-10 bg-yellow-50 border-2 border-yellow-400 rounded-2xl p-6 flex items-start gap-4">
        <svg class="w-7 h-7 text-yellow-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-yellow-700 text-base leading-relaxed">
            Tekan <strong>Tandai Sudah Lunas</strong> setelah penghuni membayar, atau tekan <strong>Tagih via WA</strong>
            untuk kirim pesan pengingat otomatis ke WhatsApp penghuni yang menunggak.
        </p>
    </div>

</div>

@endsection
