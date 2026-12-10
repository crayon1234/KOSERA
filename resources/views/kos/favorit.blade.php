@extends('layouts.app')
@section('title', 'Favorit Saya – KOSERA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8 flex items-center justify-between flex-wrap gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 flex items-center gap-3">
                <svg class="w-8 h-8 text-red-500 fill-current" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                Favorit Saya
            </h1>
            <p class="text-gray-500 mt-1">
                {{ count($kosFavorit) > 0 ? count($kosFavorit) . ' kos tersimpan' : 'Belum ada kos yang disimpan' }}
            </p>
        </div>
        @if(count($kosFavorit) > 0)
        <a href="{{ route('kos.cari') }}" class="text-primary-600 hover:text-primary-700 font-semibold text-sm flex items-center gap-1 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            Cari Kos Lainnya
        </a>
        @endif
    </div>

    @if(count($kosFavorit) > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($kosFavorit as $kos)
                @include('components._card-kos', ['kos' => $kos])
            @endforeach
        </div>
    @else
        {{-- State Kosong --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div class="w-28 h-28 bg-red-50 rounded-full flex items-center justify-center mb-6">
                <svg class="w-14 h-14 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gray-700 mb-2">Favorit Masih Kosong</h2>
            <p class="text-gray-400 mb-8 max-w-sm leading-relaxed">
                Simpan kos favoritmu dengan menekan ikon ❤️ pada kartu kos saat menjelajahi daftar kos.
            </p>
            <a href="{{ route('kos.cari') }}"
               class="bg-primary-600 hover:bg-primary-700 text-white font-bold px-8 py-4 rounded-2xl text-base transition-colors shadow-md">
                Mulai Cari Kos
            </a>
        </div>
    @endif

</div>
@endsection
