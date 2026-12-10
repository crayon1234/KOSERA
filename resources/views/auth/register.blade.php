@extends('layouts.app')
@section('title', 'Daftar Pemilik Kos – KOSERA')

@section('content')
<div class="min-h-screen bg-gray-100 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">

        {{-- Logo --}}
        <div class="text-center mb-8">
            <a href="{{ route('beranda') }}" class="inline-flex items-center gap-2">
                <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center shadow-md">
                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h4a1 1 0 001-1v-3h2v3a1 1 0 001 1h4a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                </div>
                <span class="text-2xl font-black text-primary-600">KOSERA</span>
            </a>
            <h1 class="text-2xl font-extrabold text-gray-900 mt-4">Daftar sebagai Pemilik Kos</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola kos dan penghuni Anda dengan mudah</p>
        </div>

        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">

            <form action="{{ route('register.post') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                {{-- Nama --}}
                <div class="flex flex-col gap-1.5">
                    <label for="nama" class="text-gray-800 text-base font-bold">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama"
                        value="{{ old('nama') }}" autocomplete="name" required
                        placeholder="Nama lengkap Anda"
                        class="px-4 py-3.5 border-2 rounded-xl text-gray-800 text-base focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition
                               {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                    @error('nama')<p class="text-red-500 text-sm font-medium">{{ $message }}</p>@enderror
                </div>

                {{-- Email --}}
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-gray-800 text-base font-bold">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}" autocomplete="email" required
                        placeholder="email@contoh.com"
                        class="px-4 py-3.5 border-2 rounded-xl text-gray-800 text-base focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition
                               {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                    @error('email')<p class="text-red-500 text-sm font-medium">{{ $message }}</p>@enderror
                </div>

                {{-- No WA --}}
                <div class="flex flex-col gap-1.5">
                    <label for="no_wa" class="text-gray-800 text-base font-bold">
                        Nomor WhatsApp <span class="text-red-500">*</span>
                    </label>
                    <input type="tel" id="no_wa" name="no_wa"
                        value="{{ old('no_wa') }}" inputmode="numeric" required
                        placeholder="08xxxxxxxxxx"
                        class="px-4 py-3.5 border-2 rounded-xl text-gray-800 text-base focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition
                               {{ $errors->has('no_wa') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                    @error('no_wa')<p class="text-red-500 text-sm font-medium">{{ $message }}</p>@enderror
                </div>

                {{-- Password --}}
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-gray-800 text-base font-bold">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password" name="password" required
                        autocomplete="new-password"
                        placeholder="Minimal 6 karakter"
                        class="px-4 py-3.5 border-2 rounded-xl text-gray-800 text-base focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition
                               {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                    @error('password')<p class="text-red-500 text-sm font-medium">{{ $message }}</p>@enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="flex flex-col gap-1.5">
                    <label for="password_confirmation" class="text-gray-800 text-base font-bold">
                        Ulangi Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password_confirmation"
                        name="password_confirmation" required
                        autocomplete="new-password"
                        placeholder="Ulangi password di atas"
                        class="px-4 py-3.5 border-2 border-gray-200 bg-gray-50 rounded-xl text-gray-800 text-base focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition">
                </div>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full flex items-center justify-center gap-3 bg-primary-600 hover:bg-primary-700 active:scale-[0.98]
                           text-white font-black text-xl py-5 rounded-2xl shadow-lg border-b-4 border-primary-800 transition-all duration-200 mt-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Buat Akun Sekarang
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-500 text-sm">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-primary-600 hover:text-primary-700 font-semibold transition-colors">
                        Login di sini
                    </a>
                </p>
            </div>
        </div>

        <p class="text-center text-gray-400 text-xs mt-6">
            <a href="{{ route('beranda') }}" class="hover:text-gray-600 transition-colors">← Kembali ke Beranda</a>
        </p>
    </div>
</div>
@endsection
