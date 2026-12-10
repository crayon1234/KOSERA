@extends('layouts.app')

@section('title', 'Detail Kamar ' . $kamar->nomor_kamar . ' – KOSERA')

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
            <span class="text-gray-700 font-semibold">Detail Kamar {{ $kamar->nomor_kamar }}</span>
        </nav>
    </div>

    {{-- Card --}}
    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden">

        {{-- Header Card --}}
        <div class="{{ $kamar->status_bayar === 'lunas' ? 'bg-green-600' : 'bg-red-600' }} px-8 py-7">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center gap-4">
                    <div class="bg-white/20 rounded-2xl p-3">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-white/80 text-base font-medium">Kamar</p>
                        <h1 class="text-4xl font-extrabold text-white leading-tight">{{ $kamar->nomor_kamar }}</h1>
                    </div>
                </div>
                <span class="text-white text-lg font-black px-5 py-2 bg-white/20 rounded-2xl uppercase tracking-wide">
                    {{ $kamar->status_bayar === 'lunas' ? '✅ LUNAS' : '❌ NUNGGAK' }}
                </span>
            </div>
        </div>

        {{-- Body --}}
        <div class="px-8 py-10 flex flex-col gap-6">

            {{-- Status Alert --}}
            @if($kamar->status_bayar === 'nunggak')
            <div class="bg-red-50 border-2 border-red-400 rounded-2xl px-5 py-4 text-center">
                <p class="text-red-700 text-4xl font-black leading-none">
                    NUNGGAK {{ $kamar->tunggakan_hari }} HARI!
                </p>
                <p class="text-red-500 text-base font-semibold mt-2">
                    Sejak {{ $kamar->jatuh_tempo_format }}
                </p>
            </div>
            @endif

            {{-- Info Rows --}}
            <div class="flex flex-col gap-4">

                @php
                    $rows = [
                        ['label' => 'Nama Penyewa',       'value' => $kamar->nama,   'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                        ['label' => 'Nomor Kamar',        'value' => $kamar->nomor_kamar,    'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
                        ['label' => 'Harga Sewa / Bulan', 'value' => 'Rp ' . number_format($kamar->harga, 0, ',', '.'), 'icon' => 'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z'],
                        ['label' => 'Jatuh Tempo',        'value' => $kamar->jatuh_tempo_format,    'icon' => 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
                        ['label' => 'Tanggal Masuk',      'value' => $kamar->tgl_masuk->locale('id')->translatedFormat('d F Y'),      'icon' => 'M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1'],
                        ['label' => 'Nomor WhatsApp',     'value' => $kamar->whatsapp,    'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
                    ];
                @endphp

                @foreach($rows as $row)
                <div class="flex items-center gap-4 bg-gray-50 rounded-2xl px-5 py-4">
                    <div class="bg-primary-100 rounded-xl p-2.5 shrink-0">
                        <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $row['icon'] }}"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-gray-500 text-sm font-semibold uppercase tracking-wide">{{ $row['label'] }}</p>
                        <p class="text-gray-900 text-xl font-bold truncate">{{ $row['value'] }}</p>
                    </div>
                </div>
                @endforeach

            </div>

            <hr class="border-gray-100">

            {{-- Tombol Aksi --}}
            <div class="flex flex-col gap-3">

                @if($kamar->status_bayar === 'nunggak')
                @php
                    $noWa = preg_replace('/^0/', '62', $kamar->whatsapp);
                    $pesanWA = urlencode(
                        "Halo " . $kamar->nama . ", ini pengingat dari pemilik kos. " .
                        "Pembayaran kamar " . $kamar->nomor_kamar . " Anda sudah melewati jatuh tempo " .
                        "(" . $kamar->jatuh_tempo_format . ") selama " . $kamar->tunggakan_hari . " hari. " .
                        "Mohon segera lakukan pembayaran. Terima kasih 🙏"
                    );
                    $urlWA = "https://wa.me/" . $noWa . "?text=" . $pesanWA;
                @endphp
                <a href="{{ $urlWA }}" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-4 bg-green-500 hover:bg-green-600 active:scale-95 text-white font-black text-2xl py-5 px-6 rounded-2xl shadow-xl transition-all duration-150 border-b-4 border-green-700">
                    <svg class="w-8 h-8 shrink-0" viewBox="0 0 32 32" fill="currentColor">
                        <path d="M16.003 2.667C8.639 2.667 2.667 8.638 2.667 16c0 2.354.62 4.661 1.797 6.688L2.667 29.333l6.854-1.77A13.272 13.272 0 0016.003 29.333C23.365 29.333 29.333 23.361 29.333 16S23.365 2.667 16.003 2.667zm5.843 18.01c-.32-.16-1.894-.934-2.188-1.04-.294-.107-.508-.16-.722.16-.214.32-.828 1.04-.975 1.254-.147.213-.294.24-.613.08-.32-.16-1.35-.497-2.572-1.588-.95-.849-1.59-1.896-1.777-2.217-.186-.32-.02-.493.14-.652.144-.143.32-.373.48-.56.16-.186.213-.32.32-.533.107-.213.054-.4-.027-.56-.08-.16-.722-1.74-.988-2.38-.26-.627-.525-.54-.722-.55-.186-.008-.4-.01-.614-.01-.213 0-.56.08-.853.4s-1.12 1.094-1.12 2.668 1.147 3.094 1.307 3.307c.16.213 2.254 3.44 5.463 4.825.764.33 1.36.527 1.824.674.766.244 1.464.21 2.015.127.614-.091 1.893-.773 2.16-1.52.268-.746.268-1.386.187-1.52-.08-.133-.294-.213-.614-.373z"/>
                    </svg>
                    Tagih via WA
                </a>
                @endif

                <a href="{{ route('pemilik.penghuni.edit', $kamar->id) }}"
                   class="flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 active:scale-95 text-white font-bold text-lg py-4 px-6 rounded-2xl shadow-md transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Data Penghuni
                </a>

                <a href="{{ route('pemilik.dashboard') }}"
                   class="flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-500 hover:text-gray-700 font-semibold text-lg py-4 px-6 rounded-2xl border-2 border-gray-200 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
