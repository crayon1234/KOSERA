@extends('layouts.app')
@section('title', 'Cari Kos – KOSERA')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Judul --}}
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Hasil Pencarian Kos</h1>
        <p class="text-gray-500 mt-1">
            @if($totalHasil > 0)
                Ditemukan <span class="font-semibold text-gray-800">{{ $totalHasil }}</span> kos sesuai kriteria Anda
            @else
                Tidak ada kos yang ditemukan
            @endif
        </p>
    </div>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- ════════════ SIDEBAR FILTER (25%) ════════════ --}}
        <aside class="w-full lg:w-72 shrink-0">
            <form action="{{ route('kos.cari') }}" method="GET" id="form-filter">

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-20">
                    <h2 class="text-base font-bold text-gray-800 mb-5 flex items-center gap-2">
                        <svg class="w-5 h-5 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                        Filter Pencarian
                    </h2>

                    {{-- Lokasi --}}
                    <div class="mb-5">
                        <label class="text-sm font-semibold text-gray-700 mb-2 block">Cari Lokasi / Nama</label>
                        <input type="text" name="lokasi" value="{{ $query['lokasi'] ?? '' }}"
                            placeholder="Nama kos atau kota..."
                            class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition">
                    </div>

                    <hr class="border-gray-100 mb-5">

                    {{-- Rentang Harga --}}
                    <div class="mb-5">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Rentang Harga</h3>
                        @php $opsiHarga = [
                            ['label' => 'Di bawah Rp 500.000',    'value' => '0-500000'],
                            ['label' => 'Rp 500 rb – 1 juta',     'value' => '500000-1000000'],
                            ['label' => 'Rp 1 juta – 1,5 juta',   'value' => '1000000-1500000'],
                            ['label' => 'Di atas Rp 1,5 juta',    'value' => '1500000-up'],
                        ]; @endphp
                        <div class="space-y-2">
                            @foreach($opsiHarga as $o)
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="radio" name="harga" value="{{ $o['value'] }}"
                                    {{ ($query['harga'] ?? '') === $o['value'] ? 'checked' : '' }}
                                    class="w-4 h-4 text-primary-600 cursor-pointer">
                                <span class="text-sm text-gray-600 group-hover:text-primary-600 transition-colors">{{ $o['label'] }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <hr class="border-gray-100 mb-5">

                    {{-- Tipe Kos --}}
                    <div class="mb-5">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Tipe Kos</h3>
                        <div class="space-y-2">
                            @foreach(['Semua' => '', 'Putra' => 'putra', 'Putri' => 'putri', 'Campur' => 'campur'] as $label => $val)
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="radio" name="tipe" value="{{ $val }}"
                                    {{ ($query['tipe'] ?? '') === $val ? 'checked' : '' }}
                                    class="w-4 h-4 text-primary-600 cursor-pointer">
                                <span class="text-sm text-gray-600 group-hover:text-primary-600 transition-colors">{{ $label }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <hr class="border-gray-100 mb-5">

                    {{-- Fasilitas --}}
                    <div class="mb-5">
                        <h3 class="text-sm font-semibold text-gray-700 mb-3">Fasilitas</h3>
                        @php $fasilitasList = ['WiFi','AC','Kamar Mandi Dalam','Parkir Motor','Parkir Mobil','Laundry','Dapur Bersama','CCTV']; @endphp
                        <div class="space-y-2">
                            @foreach($fasilitasList as $f)
                            <label class="flex items-center gap-2.5 cursor-pointer group">
                                <input type="checkbox" name="fasilitas[]" value="{{ strtolower($f) }}"
                                    {{ in_array(strtolower($f), array_map('strtolower', $query['fasilitas'] ?? [])) ? 'checked' : '' }}
                                    class="w-4 h-4 text-primary-600 rounded cursor-pointer">
                                <span class="text-sm text-gray-600 group-hover:text-primary-600 transition-colors">{{ $f }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 rounded-xl text-sm transition-colors">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('kos.cari') }}" class="block text-center mt-2 text-sm text-gray-400 hover:text-gray-600 transition-colors">Reset Filter</a>
                </div>

            </form>
        </aside>

        {{-- ════════════ HASIL (75%) ════════════ --}}
        <div class="flex-1 min-w-0">

            {{-- Sort --}}
            <div class="flex items-center justify-between mb-5">
                <p class="text-sm text-gray-500">
                    Menampilkan <span class="font-semibold text-gray-700">{{ $totalHasil }}</span> kos
                </p>
                <select onchange="this.form.submit()" form="form-filter" name="sort"
                    class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-600 bg-white focus:outline-none focus:ring-2 focus:ring-primary-500 cursor-pointer">
                    <option value="relevan"    {{ ($query['sort'] ?? '') === 'relevan'    ? 'selected' : '' }}>Paling Relevan</option>
                    <option value="harga_asc"  {{ ($query['sort'] ?? '') === 'harga_asc'  ? 'selected' : '' }}>Harga Termurah</option>
                    <option value="harga_desc" {{ ($query['sort'] ?? '') === 'harga_desc' ? 'selected' : '' }}>Harga Termahal</option>
                    <option value="rating"     {{ ($query['sort'] ?? '') === 'rating'     ? 'selected' : '' }}>Rating Tertinggi</option>
                </select>
            </div>

            @if($totalHasil > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach($hasil as $kos)
                        @include('components._card-kos', ['kos' => $kos])
                    @endforeach
                </div>
            @else
                {{-- State kosong --}}
                <div class="flex flex-col items-center justify-center py-20 text-center">
                    <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-5">
                        <svg class="w-12 h-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-700 mb-2">Kos Tidak Ditemukan</h3>
                    <p class="text-gray-400 text-sm mb-6 max-w-xs">Coba ubah kata kunci pencarian atau filter yang digunakan</p>
                    <a href="{{ route('kos.cari') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold px-6 py-3 rounded-xl text-sm transition-colors">
                        Reset Pencarian
                    </a>
                </div>
            @endif

        </div>

    </div>
</div>
@endsection
