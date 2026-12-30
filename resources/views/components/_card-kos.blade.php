{{--
    Komponen Card Kos — reusable
    Variabel: $kos (Eloquent Model atau array)
--}}
@php
    // Support both Eloquent object and array
    $isModel       = is_object($kos);
    $kosId         = $isModel ? $kos->id         : $kos['id'];
    $kosNama       = $isModel ? $kos->nama        : $kos['nama'];
    $kosFoto       = $isModel ? $kos->foto_utama_url : $kos['foto_utama'];
    $kosTipe       = $isModel ? $kos->tipe        : $kos['tipe'];
    $kosRating     = $isModel ? $kos->rating      : $kos['rating'];
    $kosHarga      = $isModel ? $kos->harga       : $kos['harga'];
    $kosJarak      = $isModel ? ($kos->jarak ?? '-') : ($kos['jarak'] ?? '-');
    $kosTersedia   = $isModel ? $kos->tersedia    : ($kos['tersedia'] ?? true);
    $kosFasilitas  = $isModel
        ? $kos->fasilitasKamar->pluck('nama')->toArray()
        : ($kos['fasilitas'] ?? []);

    $favoriteIds   = session('favorit', []);
    $bandingkanIds = session('bandingkan', []);
    $isFavorit     = in_array($kosId, $favoriteIds);
    $isBandingkan  = in_array($kosId, $bandingkanIds);
@endphp

<article class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md hover:-translate-y-0.5 transition-all duration-200 flex flex-col group">

    {{-- Foto --}}
    <div class="relative h-48 overflow-hidden">
        <img src="{{ $kosFoto }}"
             alt="Foto {{ $kosNama }}"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
             loading="lazy">

        {{-- Badge Tipe --}}
        <span class="absolute top-3 left-3 text-xs font-bold px-2.5 py-1 rounded-full shadow
            @if($kosTipe === 'Putra') bg-blue-500 text-white
            @elseif($kosTipe === 'Putri') bg-pink-500 text-white
            @else bg-green-500 text-white @endif">
            {{ $kosTipe }}
        </span>

        {{-- Badge Tidak Tersedia --}}
        @if(!$kosTersedia)
            <div class="absolute inset-0 bg-black/50 flex items-center justify-center">
                <span class="bg-red-600 text-white text-sm font-bold px-4 py-2 rounded-xl">Kamar Penuh</span>
            </div>
        @endif

        {{-- Badge Rating --}}
        <span class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm text-yellow-600 text-xs font-bold px-2 py-1 rounded-full flex items-center gap-1">
            <svg class="w-3 h-3 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            {{ number_format($kosRating, 1) }}
        </span>

        {{-- Tombol Favorit --}}
        <form action="{{ route('kos.favorit.toggle', $kosId) }}" method="POST" class="absolute bottom-3 right-3">
            @csrf
            <button type="submit"
                class="w-8 h-8 rounded-full bg-white/90 backdrop-blur-sm flex items-center justify-center shadow hover:scale-110 transition-transform"
                title="{{ $isFavorit ? 'Hapus dari favorit' : 'Simpan ke favorit' }}">
                <svg class="w-4 h-4 {{ $isFavorit ? 'text-red-500 fill-current' : 'text-gray-400' }}"
                     fill="{{ $isFavorit ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
            </button>
        </form>
    </div>

    {{-- Info --}}
    <div class="p-4 flex flex-col flex-1">

        <h3 class="font-semibold text-gray-800 text-base leading-snug hover:text-primary-600 transition-colors">
            <a href="{{ route('kos.detail', $kosId) }}">{{ $kosNama }}</a>
        </h3>

        <div class="flex items-center gap-1 mt-1 text-gray-400 text-xs">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            {{ $kosJarak }}
        </div>

        {{-- Fasilitas tags --}}
        <div class="flex flex-wrap gap-1.5 mt-3">
            @foreach(array_slice($kosFasilitas, 0, 3) as $f)
                <span class="bg-primary-50 text-primary-700 text-xs font-medium px-2 py-0.5 rounded-full border border-primary-100">{{ $f }}</span>
            @endforeach
            @if(count($kosFasilitas) > 3)
                <span class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded-full">+{{ count($kosFasilitas) - 3 }}</span>
            @endif
        </div>

        <div class="flex-1"></div>

        {{-- Harga + aksi --}}
        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
            <div>
                <span class="text-primary-600 font-bold text-lg">Rp {{ number_format($kosHarga, 0, ',', '.') }}</span>
                <span class="text-gray-400 text-xs">/bln</span>
            </div>
            <div class="flex items-center gap-1.5">
                {{-- Bandingkan --}}
                <form action="{{ route('kos.bandingkan.toggle', $kosId) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="w-8 h-8 rounded-lg flex items-center justify-center border-2 transition-colors
                               {{ $isBandingkan ? 'border-primary-600 bg-primary-600 text-white' : 'border-gray-200 text-gray-400 hover:border-primary-500 hover:text-primary-600' }}"
                        title="{{ $isBandingkan ? 'Hapus dari bandingkan' : 'Tambah ke bandingkan' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </button>
                </form>
                {{-- Detail --}}
                <a href="{{ route('kos.detail', $kosId) }}"
                   class="bg-primary-600 hover:bg-primary-700 text-white text-xs font-semibold px-3 py-2 rounded-lg transition-colors">
                    Lihat Detail
                </a>
            </div>
        </div>

    </div>
</article>
