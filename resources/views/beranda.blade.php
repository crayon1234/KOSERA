@extends('layouts.app')
@section('title', 'KOSERA – Temukan Kos Impianmu')

@section('content')

{{-- ═══════════════════ HERO ═══════════════════ --}}
<section class="relative bg-gradient-to-br from-primary-600 via-primary-700 to-indigo-800 text-white overflow-hidden">
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-white/5 rounded-full"></div>
        <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-white/5 rounded-full"></div>
    </div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 py-20 text-center">
        <h1 class="text-4xl sm:text-5xl font-black leading-tight mb-4">
            Temukan Kos <span class="text-yellow-300">Impianmu</span>
        </h1>
        <p class="text-primary-100 text-lg mb-10 max-w-xl mx-auto">
            Ribuan pilihan kos terbaik, lengkap dengan fasilitas dan harga terjangkau.
        </p>

        <div class="bg-white rounded-2xl shadow-2xl p-4 sm:p-6 max-w-3xl mx-auto">
            <form action="{{ route('kos.cari') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 relative">
                    <span class="absolute inset-y-0 left-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </span>
                    <input type="text" name="lokasi" placeholder="Masukkan nama kos atau kota..."
                        value="{{ request('lokasi') }}"
                        class="w-full pl-10 pr-4 py-3 rounded-xl border border-gray-200 text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                </div>
                <select name="tipe"
                    class="sm:w-36 px-4 py-3 rounded-xl border border-gray-200 text-gray-600 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 transition cursor-pointer">
                    <option value="">Semua Tipe</option>
                    <option value="putra">Putra</option>
                    <option value="putri">Putri</option>
                    <option value="campur">Campur</option>
                </select>
                <button type="submit"
                    class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-3 rounded-xl text-sm transition flex items-center justify-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    Cari Kos
                </button>
            </form>
        </div>

        <div class="mt-10 flex justify-center gap-8 sm:gap-14 text-sm text-primary-100">
            <div class="text-center"><div class="text-2xl font-black text-white">2.400+</div><div>Kos Tersedia</div></div>
            <div class="text-center"><div class="text-2xl font-black text-white">150+</div><div>Kota</div></div>
            <div class="text-center"><div class="text-2xl font-black text-white">12.000+</div><div>Pengguna Aktif</div></div>
        </div>
    </div>
</section>

{{-- ═══════════════════ KATEGORI HARGA ═══════════════════ --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center mb-10">
        <h2 class="text-3xl font-extrabold text-gray-900">Cari Sesuai Budget</h2>
        <p class="text-gray-500 mt-2">Semua rentang harga tersedia untuk Anda</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        @foreach($kategoriHarga as $kat)
        <a href="{{ route('kos.cari', ['harga' => $kat['slug'] === 'murah' ? '0-500000' : ($kat['slug'] === 'menengah' ? '500000-1000000' : '1000000-up')]) }}"
           class="group bg-white rounded-2xl border-2 border-gray-100 hover:border-primary-400 p-7 text-center shadow-sm hover:shadow-md transition-all duration-200 hover:-translate-y-1">
            <div class="text-4xl mb-3">{{ $kat['ikon'] }}</div>
            <h3 class="text-xl font-extrabold text-gray-900 mb-1">{{ $kat['label'] }}</h3>
            <p class="text-sm text-gray-500">{{ $kat['range'] }}</p>
            <span class="mt-4 inline-flex items-center gap-1 text-primary-600 text-sm font-semibold group-hover:gap-2 transition-all">
                Lihat Kos
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </span>
        </a>
        @endforeach
    </div>
</section>

{{-- ═══════════════════ KOS POPULER ═══════════════════ --}}
<section class="bg-gray-100 py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-extrabold text-gray-900">🔥 Kos Populer</h2>
                <p class="text-gray-500 mt-1">Paling banyak dilihat dan direkomendasikan</p>
            </div>
            <a href="{{ route('kos.cari') }}"
               class="hidden sm:flex items-center gap-1 text-primary-600 hover:text-primary-700 font-semibold text-sm transition-colors">
                Lihat Semua
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($kosPopuler as $kos)
                @include('components._card-kos', ['kos' => $kos])
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════ CARA KERJA ═══════════════════ --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-extrabold text-gray-900">Cara Kerja KOSERA</h2>
        <p class="text-gray-500 mt-2">Sangat mudah, hanya 3 langkah</p>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
        @php $langkah = [
            ['nomor' => '1', 'judul' => 'Cari Kos', 'deskripsi' => 'Masukkan lokasi atau nama kos. Filter berdasarkan harga, tipe, dan fasilitas yang kamu butuhkan.', 'warna' => 'bg-primary-100 text-primary-600', 'ikon' => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
            ['nomor' => '2', 'judul' => 'Bandingkan & Pilih', 'deskripsi' => 'Lihat detail lengkap, bandingkan 2 kos sekaligus, dan simpan favorit untuk dipilih nanti.', 'warna' => 'bg-yellow-100 text-yellow-600', 'ikon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
            ['nomor' => '3', 'judul' => 'Hubungi Pemilik', 'deskripsi' => 'Langsung chat pemilik kos via WhatsApp. Tidak perlu daftar akun, langsung proses saja!', 'warna' => 'bg-green-100 text-green-600', 'ikon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
        ]; @endphp
        @foreach($langkah as $l)
        <div class="text-center">
            <div class="w-16 h-16 {{ $l['warna'] }} rounded-2xl mx-auto flex items-center justify-center mb-5 shadow-sm">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $l['ikon'] }}"/>
                </svg>
            </div>
            <div class="text-primary-600 text-sm font-bold mb-2">LANGKAH {{ $l['nomor'] }}</div>
            <h3 class="text-xl font-extrabold text-gray-900 mb-2">{{ $l['judul'] }}</h3>
            <p class="text-gray-500 text-sm leading-relaxed">{{ $l['deskripsi'] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- ═══════════════════ TESTIMONI ═══════════════════ --}}
<section class="bg-primary-600 py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-extrabold text-white">Kata Mereka tentang KOSERA</h2>
            <p class="text-primary-100 mt-2">Ribuan penyewa sudah percaya pada kami</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            @foreach($testimoni as $t)
            <div class="bg-white rounded-2xl p-6 shadow-lg">
                <div class="flex items-center gap-1 mb-3">
                    @for($i=1;$i<=5;$i++)
                        <svg class="w-4 h-4 {{ $i <= $t['bintang'] ? 'text-yellow-400 fill-current' : 'text-gray-200 fill-current' }}" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                </div>
                <p class="text-gray-700 text-sm leading-relaxed mb-4">"{{ $t['komentar'] }}"</p>
                <div class="flex items-center gap-3">
                    <img src="{{ $t['foto'] }}" alt="{{ $t['nama'] }}" class="w-10 h-10 rounded-full object-cover">
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $t['nama'] }}</p>
                        <p class="text-gray-400 text-xs">{{ $t['kota'] }}</p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════ CTA BAWAH ═══════════════════ --}}
<section class="max-w-4xl mx-auto px-4 sm:px-6 py-16 text-center">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-3">Siap Menemukan Kos Impianmu?</h2>
    <p class="text-gray-500 mb-8">Mulai pencarian sekarang dan temukan ratusan pilihan kos terbaik</p>
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('kos.cari') }}"
           class="inline-flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 text-white font-bold px-8 py-4 rounded-2xl text-lg shadow-lg transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Mulai Cari Kos
        </a>
        <a href="{{ route('kos.favorit') }}"
           class="inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 font-bold px-8 py-4 rounded-2xl text-lg border-2 border-gray-200 shadow-sm transition-colors">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            Lihat Favorit Saya
        </a>
    </div>
</section>

@endsection
