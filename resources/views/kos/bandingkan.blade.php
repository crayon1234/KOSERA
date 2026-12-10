@extends('layouts.app')
@section('title', 'Bandingkan Kos – KOSERA')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex items-center justify-between flex-wrap gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900 flex items-center gap-3">
                <svg class="w-8 h-8 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                Bandingkan Kos
            </h1>
            <p class="text-gray-500 mt-1">Maksimal 2 kos bisa dibandingkan sekaligus</p>
        </div>
        @if($kosBandingkan->count() > 0)
        <form action="{{ route('kos.bandingkan.hapus') }}" method="POST">
            @csrf
            <button type="submit" class="text-red-500 hover:text-red-600 font-semibold text-sm flex items-center gap-1 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Kosongkan Daftar
            </button>
        </form>
        @endif
    </div>

    @if($kosBandingkan->count() === 2)
    {{-- ═══ TABEL PERBANDINGAN ═══ --}}
    @php
        $a = $kosBandingkan[0];
        $b = $kosBandingkan[1];
    @endphp

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

        {{-- Header Foto --}}
        <div class="grid grid-cols-3 border-b border-gray-100">
            <div class="p-4 bg-gray-50"></div>
            @foreach([$a, $b] as $kos)
            <div class="p-5 text-center border-l border-gray-100">
                <img src="{{ $kos->foto_utama_url }}" alt="{{ $kos->nama }}"
                     class="w-full h-36 object-cover rounded-xl mb-3">
                <h3 class="font-bold text-gray-900 text-sm leading-snug">{{ $kos->nama }}</h3>
                <p class="text-primary-600 font-black text-lg mt-1">Rp {{ number_format($kos->harga, 0, ',', '.') }}</p>
                <p class="text-gray-400 text-xs">/bulan</p>
                <form action="{{ route('kos.bandingkan.toggle', $kos->id) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="text-xs text-red-400 hover:text-red-600 transition-colors">✕ Hapus dari bandingkan</button>
                </form>
            </div>
            @endforeach
        </div>

        @php
        $baris = [
            ['label' => 'Harga / Bulan',   'kunci' => 'harga',       'format' => 'harga'],
            ['label' => 'Tipe Kos',        'kunci' => 'tipe',        'format' => 'text'],
            ['label' => 'Luas Kamar',      'kunci' => 'luas_kamar',  'format' => 'text'],
            ['label' => 'Jarak',           'kunci' => 'jarak',       'format' => 'text'],
            ['label' => 'Rating',          'kunci' => 'rating',      'format' => 'rating'],
            ['label' => 'Jumlah Ulasan',   'kunci' => 'total_ulasan','format' => 'ulasan'],
            ['label' => 'Ketersediaan',    'kunci' => 'tersedia',    'format' => 'bool'],
        ];
        @endphp

        {{-- Baris perbandingan --}}
        @foreach($baris as $i => $row)
        <div class="grid grid-cols-3 border-b border-gray-100 {{ $i % 2 === 0 ? '' : 'bg-gray-50/50' }}">
            <div class="p-4 flex items-center">
                <span class="text-sm font-semibold text-gray-600">{{ $row['label'] }}</span>
            </div>
            @foreach([$a, $b] as $kos)
            <div class="p-4 border-l border-gray-100 flex items-center justify-center">
                @if($row['format'] === 'harga')
                    <span class="font-bold text-primary-600 text-sm">Rp {{ number_format($kos->{$row['kunci']}, 0, ',', '.') }}</span>
                @elseif($row['format'] === 'rating')
                    <span class="flex items-center gap-1 font-bold text-yellow-600 text-sm">
                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        {{ number_format($kos->{$row['kunci']}, 1) }}
                    </span>
                @elseif($row['format'] === 'ulasan')
                    <span class="text-sm text-gray-700">{{ $kos->{$row['kunci']} }} ulasan</span>
                @elseif($row['format'] === 'bool')
                    @if($kos->{$row['kunci']})
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">✅ Tersedia</span>
                    @else
                        <span class="bg-red-100 text-red-700 text-xs font-bold px-3 py-1 rounded-full">❌ Penuh</span>
                    @endif
                @else
                    <span class="text-sm text-gray-700 text-center">{{ $kos->{$row['kunci']} ?? '-' }}</span>
                @endif
            </div>
            @endforeach
        </div>
        @endforeach

        {{-- Fasilitas Kamar --}}
        <div class="grid grid-cols-3 border-b border-gray-100 bg-primary-50">
            <div class="p-4"><span class="text-sm font-bold text-primary-700">Fasilitas Kamar</span></div>
            @foreach([$a, $b] as $kos)
            <div class="p-4 border-l border-gray-100">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($kos->fasilitasKamar as $f)
                    <span class="bg-primary-100 text-primary-700 text-xs px-2 py-0.5 rounded-full font-medium">{{ $f->nama }}</span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        {{-- Fasilitas Umum --}}
        <div class="grid grid-cols-3 border-b border-gray-100">
            <div class="p-4"><span class="text-sm font-bold text-green-700">Fasilitas Umum</span></div>
            @foreach([$a, $b] as $kos)
            <div class="p-4 border-l border-gray-100">
                <div class="flex flex-wrap gap-1.5">
                    @foreach($kos->fasilitasUmum as $f)
                    <span class="bg-green-100 text-green-700 text-xs px-2 py-0.5 rounded-full font-medium">{{ $f->nama }}</span>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        {{-- Tombol pilih --}}
        <div class="grid grid-cols-3">
            <div class="p-4"></div>
            @foreach([$a, $b] as $kos)
            @php
                $noWaPemilik = preg_replace('/^0/', '62', $kos->pemilik->no_wa ?? '');
                $urlWA = "https://wa.me/" . $noWaPemilik . "?text=" . urlencode("Halo, saya tertarik dengan " . $kos->nama . " di KOSERA.");
            @endphp
            <div class="p-4 border-l border-gray-100 flex flex-col gap-2">
                <a href="{{ route('kos.detail', $kos->id) }}"
                   class="block text-center bg-primary-600 hover:bg-primary-700 text-white font-semibold text-sm py-2.5 rounded-xl transition-colors">
                    Lihat Detail
                </a>
                <a href="{{ $urlWA }}" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold text-sm py-2.5 rounded-xl transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 32 32" fill="currentColor"><path d="M16.003 2.667C8.639 2.667 2.667 8.638 2.667 16c0 2.354.62 4.661 1.797 6.688L2.667 29.333l6.854-1.77A13.272 13.272 0 0016.003 29.333C23.365 29.333 29.333 23.361 29.333 16S23.365 2.667 16.003 2.667z"/></svg>
                    Hubungi WA
                </a>
            </div>
            @endforeach
        </div>

    </div>

    @elseif($kosBandingkan->count() === 1)
    {{-- Baru 1 kos --}}
    <div class="bg-white rounded-2xl border-2 border-dashed border-primary-300 p-10 text-center">
        <div class="w-20 h-20 bg-primary-50 rounded-full flex items-center justify-center mx-auto mb-5">
            <svg class="w-10 h-10 text-primary-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
        </div>
        <h2 class="text-xl font-bold text-gray-700 mb-2">Tambahkan 1 Kos Lagi</h2>
        <p class="text-gray-400 text-sm mb-2">Kamu sudah memilih <strong class="text-gray-700">{{ $kosBandingkan[0]->nama }}</strong>.</p>
        <p class="text-gray-400 text-sm mb-6">Pilih 1 kos lagi dari halaman pencarian untuk mulai membandingkan.</p>
        <a href="{{ route('kos.cari') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-bold px-8 py-3 rounded-xl text-sm transition-colors">
            Cari Kos Pembanding
        </a>
    </div>

    @else
    {{-- Belum ada kos --}}
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <div class="w-28 h-28 bg-primary-50 rounded-full flex items-center justify-center mb-6">
            <svg class="w-14 h-14 text-primary-200" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-700 mb-2">Belum Ada Kos untuk Dibandingkan</h2>
        <p class="text-gray-400 mb-8 max-w-sm leading-relaxed">
            Tambahkan kos ke daftar bandingkan dengan menekan ikon ⚖️ pada kartu kos.
        </p>
        <a href="{{ route('kos.cari') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-bold px-8 py-4 rounded-2xl text-base transition-colors shadow-md">
            Mulai Cari Kos
        </a>
    </div>
    @endif

</div>
@endsection
