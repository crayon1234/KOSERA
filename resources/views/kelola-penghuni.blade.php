@extends('layouts.app')

@section('title', 'Tambah Penghuni Baru – KOSERA')

@section('content')

<div class="min-h-screen bg-gray-100 py-10 px-4 sm:px-6">

    {{-- Breadcrumb --}}
    <div class="max-w-2xl mx-auto mb-6">
        <nav class="flex items-center gap-2 text-base text-gray-500">
            <a href="{{ route('pemilik.dashboard') }}"
               class="hover:text-primary-600 transition-colors font-medium flex items-center gap-1">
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

    {{-- Card Utama --}}
    <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-lg shadow-gray-200/80 border border-gray-100 overflow-hidden">

        {{-- Header Card --}}
        <div class="bg-primary-600 px-8 py-7">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 rounded-2xl p-3">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-3xl font-extrabold text-white leading-tight">Tambah Penghuni Baru</h1>
                    <p class="text-primary-100 text-base mt-1">Isi semua data di bawah dengan lengkap dan benar.</p>
                </div>
            </div>
        </div>

        {{-- Form Body --}}
        <div class="px-8 py-10">

            <form action="{{ route('pemilik.penghuni.store') }}" method="POST" novalidate class="flex flex-col gap-8">
                @csrf

                {{-- 1. Pilih Kamar --}}
                <div class="flex flex-col gap-2">
                    <label for="kamar" class="text-gray-800 text-xl font-bold flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        Pilih Kamar <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <select id="kamar" name="kamar" required
                            class="w-full appearance-none bg-gray-50 border-2 rounded-2xl px-5 py-4 text-gray-800 text-lg font-medium
                                   focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 focus:bg-white
                                   transition-all duration-200 cursor-pointer
                                   {{ $errors->has('kamar') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                            <option value="" disabled {{ old('kamar') ? '' : 'selected' }}>-- Pilih nomor kamar --</option>
                            @foreach($daftarKamar as $kode => $label)
                                <option value="{{ $kode }}" {{ old('kamar') == $kode ? 'selected' : '' }}>
                                    🚪 {{ $label }}
                                </option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute inset-y-0 right-5 flex items-center">
                            <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </div>
                    @error('kamar')
                        <p class="text-red-500 text-sm font-semibold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- 2. Nama Lengkap --}}
                <div class="flex flex-col gap-2">
                    <label for="nama" class="text-gray-800 text-xl font-bold flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        Nama Lengkap Anak Kos <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                        placeholder="Contoh: Budi Santoso" autocomplete="name" required
                        class="w-full bg-gray-50 border-2 rounded-2xl px-5 py-4 text-gray-800 text-lg font-medium
                               placeholder:text-gray-400 placeholder:font-normal
                               focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 focus:bg-white
                               transition-all duration-200
                               {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    @error('nama')
                        <p class="text-red-500 text-sm font-semibold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- 3. Nomor WhatsApp --}}
                <div class="flex flex-col gap-2">
                    <label for="whatsapp" class="text-gray-800 text-xl font-bold flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" viewBox="0 0 32 32" fill="currentColor">
                            <path d="M16.003 2.667C8.639 2.667 2.667 8.638 2.667 16c0 2.354.62 4.661 1.797 6.688L2.667 29.333l6.854-1.77A13.272 13.272 0 0016.003 29.333C23.365 29.333 29.333 23.361 29.333 16S23.365 2.667 16.003 2.667zm5.843 18.01c-.32-.16-1.894-.934-2.188-1.04-.294-.107-.508-.16-.722.16-.214.32-.828 1.04-.975 1.254-.147.213-.294.24-.613.08-.32-.16-1.35-.497-2.572-1.588-.95-.849-1.59-1.896-1.777-2.217-.186-.32-.02-.493.14-.652.144-.143.32-.373.48-.56.16-.186.213-.32.32-.533.107-.213.054-.4-.027-.56-.08-.16-.722-1.74-.988-2.38-.26-.627-.525-.54-.722-.55-.186-.008-.4-.01-.614-.01-.213 0-.56.08-.853.4s-1.12 1.094-1.12 2.668 1.147 3.094 1.307 3.307c.16.213 2.254 3.44 5.463 4.825.764.33 1.36.527 1.824.674.766.244 1.464.21 2.015.127.614-.091 1.893-.773 2.16-1.52.268-.746.268-1.386.187-1.52-.08-.133-.294-.213-.614-.373z"/>
                        </svg>
                        Nomor WhatsApp <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}"
                        placeholder="Contoh: 081234567890" inputmode="numeric" required
                        class="w-full bg-gray-50 border-2 rounded-2xl px-5 py-4 text-gray-800 text-lg font-medium
                               placeholder:text-gray-400 placeholder:font-normal
                               focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 focus:bg-white
                               transition-all duration-200
                               {{ $errors->has('whatsapp') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    <div class="flex items-start gap-2 bg-blue-50 border border-blue-200 rounded-xl px-4 py-3">
                        <svg class="w-5 h-5 text-blue-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-blue-700 text-base font-medium leading-snug">
                            Pastikan nomor diawali dengan angka <strong>08</strong> atau <strong>62</strong>.<br>
                            <span class="text-blue-500 font-normal">Contoh: 081234567890 atau 6281234567890</span>
                        </p>
                    </div>
                    @error('whatsapp')
                        <p class="text-red-500 text-sm font-semibold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- 4. Harga Sewa --}}
                <div class="flex flex-col gap-2">
                    <label for="harga" class="text-gray-800 text-xl font-bold flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        Harga Sewa per Bulan <span class="text-red-500">*</span>
                    </label>
                    <div class="flex items-stretch rounded-2xl border-2 overflow-hidden
                                focus-within:ring-4 focus-within:ring-primary-100 focus-within:border-primary-500
                                transition-all duration-200
                                {{ $errors->has('harga') ? 'border-red-400' : 'border-gray-200' }}">
                        <div class="bg-primary-600 px-5 flex items-center justify-center shrink-0">
                            <span class="text-white text-xl font-black tracking-tight">Rp</span>
                        </div>
                        <input type="number" id="harga" name="harga" value="{{ old('harga') }}"
                            placeholder="750000" min="0" step="50000" inputmode="numeric" required
                            class="flex-1 bg-gray-50 px-5 py-4 text-gray-800 text-lg font-medium
                                   placeholder:text-gray-400 placeholder:font-normal
                                   focus:outline-none focus:bg-white transition-all duration-200
                                   {{ $errors->has('harga') ? 'bg-red-50' : '' }}">
                    </div>
                    <p class="text-gray-400 text-sm font-normal pl-1">
                        Masukkan angka saja. Contoh: <span class="font-semibold text-gray-600">750000</span>
                    </p>
                    @error('harga')
                        <p class="text-red-500 text-sm font-semibold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- 5. Jatuh Tempo --}}
                <div class="flex flex-col gap-2">
                    <label for="jatuh_tempo" class="text-gray-800 text-xl font-bold flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        Jatuh Tempo Pembayaran <span class="text-red-500">*</span>
                    </label>
                    <input type="date" id="jatuh_tempo" name="jatuh_tempo"
                        value="{{ old('jatuh_tempo') }}" min="{{ date('Y-m-d') }}" required
                        class="w-full bg-gray-50 border-2 rounded-2xl px-5 py-4 text-gray-800 text-lg font-medium
                               focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 focus:bg-white
                               transition-all duration-200 cursor-pointer
                               {{ $errors->has('jatuh_tempo') ? 'border-red-400 bg-red-50' : 'border-gray-200' }}">
                    <p class="text-gray-400 text-sm font-normal pl-1">
                        Pilih tanggal kapan penghuni harus membayar setiap bulannya.
                    </p>
                    @error('jatuh_tempo')
                        <p class="text-red-500 text-sm font-semibold flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <hr class="border-gray-100">

                {{-- Tombol Submit --}}
                <div class="flex flex-col gap-3">
                    <button type="submit"
                        class="w-full flex items-center justify-center gap-4 bg-primary-600 hover:bg-primary-700 active:bg-primary-800 active:scale-[0.98]
                               text-white font-black text-2xl py-6 px-8 rounded-2xl shadow-lg shadow-primary-600/30
                               hover:shadow-xl border-b-4 border-primary-800 transition-all duration-200 select-none cursor-pointer">
                        <svg class="w-8 h-8 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Simpan Data Penghuni
                    </button>

                    <a href="{{ route('pemilik.dashboard') }}"
                       class="w-full flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-500 hover:text-gray-700
                              font-semibold text-lg py-4 px-8 rounded-2xl border-2 border-gray-200 transition-all duration-200 select-none">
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
