@extends('layouts.app')
@section('title', $kos->nama . ' – KOSERA')

@section('content')
@php
    $favoriteIds   = session('favorit', []);
    $bandingkanIds = session('bandingkan', []);
    $isFavorit     = in_array($kos->id, $favoriteIds);
    $isBandingkan  = in_array($kos->id, $bandingkanIds);
    $noWaPemilik   = preg_replace('/^0/', '62', $kos->pemilik->no_wa ?? '');
    $namaPemilik   = $kos->pemilik->nama ?? 'Pemilik Kos';
    $urlWA = "https://wa.me/" . $noWaPemilik . "?text=" . urlencode(
        "Halo " . $namaPemilik . ", saya tertarik dengan " . $kos->nama . " yang saya lihat di KOSERA. Apakah kamar masih tersedia?"
    );
@endphp

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6 flex-wrap">
        <a href="{{ route('beranda') }}" class="hover:text-primary-600 transition-colors">Beranda</a>
        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('kos.cari') }}" class="hover:text-primary-600 transition-colors">Cari Kos</a>
        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-700 font-medium">{{ $kos->nama }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        {{-- ════════ KONTEN KIRI (2/3) ════════ --}}
        <div class="lg:col-span-2 flex flex-col gap-8">

            {{-- Gallery --}}
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                <div class="relative h-72 sm:h-96 overflow-hidden">
                    <img id="foto-utama" src="{{ $kos->foto_utama_url }}" alt="{{ $kos->nama }}"
                         class="w-full h-full object-cover transition-opacity duration-300">
                    @if(!$kos->tersedia)
                        <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                            <span class="bg-red-600 text-white text-xl font-bold px-6 py-3 rounded-2xl">Kamar Penuh</span>
                        </div>
                    @endif
                </div>
                @if($kos->foto->count() > 1)
                <div class="flex gap-2 p-4 overflow-x-auto">
                    @foreach($kos->foto as $i => $foto)
                    <button onclick="document.getElementById('foto-utama').src='{{ $foto->url }}'"
                        class="shrink-0 w-20 h-16 rounded-xl overflow-hidden border-2 hover:border-primary-500 transition-colors {{ $i === 0 ? 'border-primary-500' : 'border-gray-200' }}">
                        <img src="{{ $foto->url }}" alt="Foto {{ $i+1 }}" class="w-full h-full object-cover">
                    </button>
                    @endforeach
                </div>
                @endif
            </div>

            {{-- Nama & Rating --}}
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-start justify-between gap-4 flex-wrap">
                    <div>
                        <div class="flex items-center gap-2 mb-2 flex-wrap">
                            <span class="text-xs font-bold px-3 py-1 rounded-full
                                {{ $kos->tipe === 'Putra' ? 'bg-blue-100 text-blue-700' : ($kos->tipe === 'Putri' ? 'bg-pink-100 text-pink-700' : 'bg-green-100 text-green-700') }}">
                                Kos {{ $kos->tipe }}
                            </span>
                            @if($kos->tersedia)
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-green-100 text-green-700">✅ Tersedia</span>
                            @else
                                <span class="text-xs font-bold px-3 py-1 rounded-full bg-red-100 text-red-700">❌ Penuh</span>
                            @endif
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">{{ $kos->nama }}</h1>
                        <p class="text-gray-500 text-sm mt-1 flex items-center gap-1">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            {{ $kos->alamat }}
                        </p>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="text-3xl font-black text-primary-600">Rp {{ number_format($kos->harga, 0, ',', '.') }}</div>
                        <div class="text-gray-400 text-sm">/bulan</div>
                        <div class="flex items-center justify-end gap-1 mt-1">
                            @for($i=1;$i<=5;$i++)<svg class="w-4 h-4 {{ $i <= round($kos->rating) ? 'text-yellow-400 fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                            <span class="text-sm font-semibold text-gray-700 ml-1">{{ number_format($kos->rating, 1) }}</span>
                            <span class="text-sm text-gray-400">({{ $kos->total_ulasan }} ulasan)</span>
                        </div>
                    </div>
                </div>

                {{-- Info cepat --}}
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mt-5 pt-5 border-t border-gray-100">
                    @php $infoItems = [
                        ['label' => 'Jarak', 'value' => $kos->jarak ?? '-', 'ikon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z'],
                        ['label' => 'Luas Kamar', 'value' => $kos->luas_kamar ?? '-', 'ikon' => 'M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4'],
                        ['label' => 'Tipe', 'value' => 'Kos ' . $kos->tipe, 'ikon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z'],
                    ]; @endphp
                    @foreach($infoItems as $item)
                    <div class="bg-gray-50 rounded-xl p-3 text-center">
                        <svg class="w-5 h-5 text-primary-600 mx-auto mb-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['ikon'] }}"/>
                        </svg>
                        <p class="text-xs text-gray-500">{{ $item['label'] }}</p>
                        <p class="text-sm font-bold text-gray-800">{{ $item['value'] }}</p>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Tab: Fasilitas / Peraturan / Ulasan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                {{-- Tab header --}}
                <div class="flex border-b border-gray-100 overflow-x-auto">
                    @foreach(['fasilitas' => 'Fasilitas', 'peraturan' => 'Peraturan', 'ulasan' => 'Ulasan ('.$kos->total_ulasan.')'] as $tab => $label)
                    <button onclick="switchTab('{{ $tab }}')" id="tab-btn-{{ $tab }}"
                        class="tab-btn shrink-0 px-6 py-4 text-sm font-semibold transition-colors border-b-2
                               {{ $tab === 'fasilitas' ? 'border-primary-600 text-primary-600' : 'border-transparent text-gray-500 hover:text-gray-700' }}">
                        {{ $label }}
                    </button>
                    @endforeach
                </div>

                {{-- Tab: Fasilitas --}}
                <div id="tab-fasilitas" class="tab-panel p-6">
                    <h3 class="text-base font-bold text-gray-800 mb-4">Fasilitas Kamar</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 mb-6">
                        @foreach($kos->fasilitasKamar as $f)
                        <div class="flex items-center gap-2 bg-primary-50 rounded-xl px-3 py-2.5">
                            <svg class="w-4 h-4 text-primary-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-sm text-primary-800 font-medium">{{ $f->nama }}</span>
                        </div>
                        @endforeach
                    </div>
                    <h3 class="text-base font-bold text-gray-800 mb-4">Fasilitas Umum</h3>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($kos->fasilitasUmum as $f)
                        <div class="flex items-center gap-2 bg-green-50 rounded-xl px-3 py-2.5">
                            <svg class="w-4 h-4 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                            <span class="text-sm text-green-800 font-medium">{{ $f->nama }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Tab: Peraturan --}}
                <div id="tab-peraturan" class="tab-panel p-6 hidden">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-base font-bold text-green-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Diperbolehkan
                            </h3>
                            <ul class="space-y-2">
                                @foreach($kos->peraturan['boleh'] as $p)
                                <li class="flex items-start gap-2 text-sm text-gray-700">
                                    <svg class="w-4 h-4 text-green-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    {{ $p }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-red-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                                Dilarang
                            </h3>
                            <ul class="space-y-2">
                                @foreach($kos->peraturan['dilarang'] as $p)
                                <li class="flex items-start gap-2 text-sm text-gray-700">
                                    <svg class="w-4 h-4 text-red-500 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/></svg>
                                    {{ $p }}
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Tab: Ulasan --}}
                <div id="tab-ulasan" class="tab-panel p-6 hidden">
                    <div class="flex items-center gap-4 mb-6 pb-6 border-b border-gray-100">
                        <div class="text-center">
                            <div class="text-5xl font-black text-gray-900">{{ number_format($kos->rating, 1) }}</div>
                            <div class="flex items-center justify-center gap-0.5 my-1">
                                @for($i=1;$i<=5;$i++)<svg class="w-4 h-4 {{ $i <= round($kos->rating) ? 'text-yellow-400 fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                            </div>
                            <div class="text-xs text-gray-500">{{ $kos->total_ulasan }} ulasan</div>
                        </div>
                    </div>
                    <div class="space-y-5">
                        @forelse($kos->ulasan as $ulasan)
                        <div class="border-b border-gray-100 pb-5 last:border-0 last:pb-0">
                            <div class="flex items-center justify-between mb-2">
                                <span class="font-semibold text-gray-800 text-sm">{{ $ulasan->nama_pengulas }}</span>
                                <div class="flex items-center gap-1">
                                    @for($i=1;$i<=5;$i++)<svg class="w-3.5 h-3.5 {{ $i <= $ulasan->bintang ? 'text-yellow-400 fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>@endfor
                                    <span class="text-xs text-gray-400 ml-1">{{ $ulasan->created_at?->locale('id')->diffForHumans() ?? 'Baru saja' }}</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 leading-relaxed">"{{ $ulasan->komentar }}"</p>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada ulasan untuk kos ini.</p>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Rekomendasi --}}
            @if($rekomendasi->count() > 0)
            <div>
                <h2 class="text-xl font-extrabold text-gray-900 mb-5">Kos Serupa yang Mungkin Cocok</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach($rekomendasi as $kos_rek)
                        @include('components._card-kos', ['kos' => $kos_rek])
                    @endforeach
                </div>
            </div>
            @endif

        </div>

        {{-- ════════ SIDEBAR KANAN (1/3) ════════ --}}
        <div class="lg:col-span-1">
            <div class="sticky top-20 flex flex-col gap-4">

                {{-- Harga Box --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="text-center mb-5">
                        <div class="text-4xl font-black text-primary-600">Rp {{ number_format($kos->harga, 0, ',', '.') }}</div>
                        <div class="text-gray-400 text-sm mt-1">per bulan</div>
                    </div>

                    {{-- CTA WA --}}
                    <a href="{{ $urlWA }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center justify-center gap-3 bg-green-500 hover:bg-green-600 active:scale-[0.98] text-white font-black text-lg py-4 px-6 rounded-2xl shadow-lg border-b-4 border-green-700 transition-all duration-150 w-full mb-3">
                        <svg class="w-6 h-6 shrink-0" viewBox="0 0 32 32" fill="currentColor">
                            <path d="M16.003 2.667C8.639 2.667 2.667 8.638 2.667 16c0 2.354.62 4.661 1.797 6.688L2.667 29.333l6.854-1.77A13.272 13.272 0 0016.003 29.333C23.365 29.333 29.333 23.361 29.333 16S23.365 2.667 16.003 2.667zm5.843 18.01c-.32-.16-1.894-.934-2.188-1.04-.294-.107-.508-.16-.722.16-.214.32-.828 1.04-.975 1.254-.147.213-.294.24-.613.08-.32-.16-1.35-.497-2.572-1.588-.95-.849-1.59-1.896-1.777-2.217-.186-.32-.02-.493.14-.652.144-.143.32-.373.48-.56.16-.186.213-.32.32-.533.107-.213.054-.4-.027-.56-.08-.16-.722-1.74-.988-2.38-.26-.627-.525-.54-.722-.55-.186-.008-.4-.01-.614-.01-.213 0-.56.08-.853.4s-1.12 1.094-1.12 2.668 1.147 3.094 1.307 3.307c.16.213 2.254 3.44 5.463 4.825.764.33 1.36.527 1.824.674.766.244 1.464.21 2.015.127.614-.091 1.893-.773 2.16-1.52.268-.746.268-1.386.187-1.52-.08-.133-.294-.213-.614-.373z"/>
                        </svg>
                        Hubungi via WA
                    </a>

                    {{-- Favorit --}}
                    <form action="{{ route('kos.favorit.toggle', $kos->id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-3 px-6 rounded-2xl border-2 font-semibold text-sm transition-all duration-200
                                   {{ $isFavorit ? 'bg-red-50 border-red-400 text-red-600 hover:bg-red-100' : 'bg-white border-gray-200 text-gray-600 hover:border-red-300 hover:text-red-500' }}">
                            <svg class="w-5 h-5 {{ $isFavorit ? 'fill-current text-red-500' : '' }}" fill="{{ $isFavorit ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                            {{ $isFavorit ? 'Tersimpan di Favorit' : 'Simpan ke Favorit' }}
                        </button>
                    </form>

                    {{-- Bandingkan --}}
                    <form action="{{ route('kos.bandingkan.toggle', $kos->id) }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-3 px-6 rounded-2xl border-2 font-semibold text-sm transition-all duration-200
                                   {{ $isBandingkan ? 'bg-primary-50 border-primary-400 text-primary-600' : 'bg-white border-gray-200 text-gray-600 hover:border-primary-300 hover:text-primary-600' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            {{ $isBandingkan ? '✓ Ditambahkan ke Bandingkan' : 'Tambah ke Bandingkan' }}
                        </button>
                    </form>

                    @if(count(session('bandingkan', [])) > 0)
                    <a href="{{ route('kos.bandingkan') }}"
                       class="mt-2 w-full flex items-center justify-center gap-2 py-2.5 text-primary-600 hover:underline font-medium text-sm">
                        Lihat Perbandingan →
                    </a>
                    @endif
                </div>

                {{-- Profil Pemilik --}}
                @if($kos->pemilik)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-base font-bold text-gray-800 mb-4">Profil Pemilik</h3>
                    <div class="flex items-center gap-4">
                        <img src="{{ $kos->pemilik->foto_url }}" alt="{{ $kos->pemilik->nama }}"
                             class="w-14 h-14 rounded-full object-cover border-2 border-gray-100">
                        <div>
                            <p class="font-bold text-gray-900">{{ $kos->pemilik->nama }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">
                                Bergabung {{ $kos->pemilik->created_at?->locale('id')->translatedFormat('F Y') ?? '-' }}
                            </p>
                            <p class="text-xs text-primary-600 font-medium">
                                {{ $kos->pemilik->kos_count ?? $kos->pemilik->kos()->count() }} kos terdaftar
                            </p>
                        </div>
                    </div>
                </div>
                @endif

            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
function switchTab(active) {
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('border-primary-600','text-primary-600');
        b.classList.add('border-transparent','text-gray-500');
    });
    document.getElementById('tab-' + active).classList.remove('hidden');
    document.getElementById('tab-btn-' + active).classList.add('border-primary-600','text-primary-600');
    document.getElementById('tab-btn-' + active).classList.remove('border-transparent','text-gray-500');
}
</script>
@endpush
@endsection
