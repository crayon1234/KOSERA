@extends('layouts.app')
@section('title', 'Login Pemilik Kos – KOSERA')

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
            <h1 class="text-2xl font-extrabold text-gray-900 mt-4">Login Pemilik Kos</h1>
            <p class="text-gray-500 text-sm mt-1">Masuk untuk mengelola kos dan penghuni Anda</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-3xl shadow-lg border border-gray-100 p-8">

            <form action="{{ route('login.post') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                {{-- Email --}}
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-gray-800 text-base font-bold">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email"
                        value="{{ old('email') }}" autocomplete="email" required autofocus
                        placeholder="email@contoh.com"
                        class="px-4 py-3.5 border-2 rounded-xl text-gray-800 text-base focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition
                               {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                    @error('email')
                        <p class="text-red-500 text-sm font-medium flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-gray-800 text-base font-bold">
                        Password <span class="text-red-500">*</span>
                    </label>
                    <input type="password" id="password" name="password"
                        autocomplete="current-password" required
                        placeholder="Minimal 6 karakter"
                        class="px-4 py-3.5 border-2 rounded-xl text-gray-800 text-base focus:outline-none focus:ring-4 focus:ring-primary-100 focus:border-primary-500 transition
                               {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                    @error('password')
                        <p class="text-red-500 text-sm font-medium flex items-center gap-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <label class="flex items-center gap-2.5 cursor-pointer">
                    <input type="checkbox" name="remember" id="remember"
                        class="w-4 h-4 text-primary-600 rounded cursor-pointer">
                    <span class="text-sm text-gray-600">Ingat saya di perangkat ini</span>
                </label>

                {{-- Submit --}}
                <button type="submit"
                    class="w-full flex items-center justify-center gap-3 bg-primary-600 hover:bg-primary-700 active:scale-[0.98]
                           text-white font-black text-xl py-5 rounded-2xl shadow-lg border-b-4 border-primary-800 transition-all duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk ke Dashboard
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-500 text-sm">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-700 font-semibold transition-colors">
                        Daftar Sekarang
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
