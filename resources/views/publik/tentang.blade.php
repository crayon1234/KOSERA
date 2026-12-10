@extends('layouts.app')
@section('title', 'Tentang KOSERA')

@section('content')

{{-- Hero --}}
<section class="bg-gradient-to-br from-primary-600 to-indigo-700 text-white py-20 px-4 text-center">
    <h1 class="text-4xl sm:text-5xl font-black mb-4">Tentang <span class="text-yellow-300">KOSERA</span></h1>
    <p class="text-primary-100 text-lg max-w-2xl mx-auto">Platform pencarian kos terpercaya yang menghubungkan pencari kos dengan pemilik kos di seluruh Indonesia.</p>
</section>

{{-- Misi & Visi --}}
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-5">
                <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-3">Misi Kami</h2>
            <p class="text-gray-600 leading-relaxed">Memudahkan setiap orang menemukan tempat tinggal yang nyaman, aman, dan sesuai budget — kapan saja dan di mana saja.</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8">
            <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center mb-5">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900 mb-3">Visi Kami</h2>
            <p class="text-gray-600 leading-relaxed">Menjadi platform kos terbesar dan terpercaya di Indonesia yang digunakan oleh jutaan pengguna aktif.</p>
        </div>
    </div>
</section>

{{-- Statistik --}}
<section class="bg-primary-600 py-14">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 grid grid-cols-2 sm:grid-cols-4 gap-8 text-center text-white">
        @foreach([['angka'=>'2.400+','label'=>'Kos Terdaftar'],['angka'=>'150+','label'=>'Kota'],['angka'=>'12.000+','label'=>'Pengguna Aktif'],['angka'=>'2019','label'=>'Tahun Berdiri']] as $stat)
        <div>
            <div class="text-4xl font-black">{{ $stat['angka'] }}</div>
            <div class="text-primary-100 text-sm mt-1">{{ $stat['label'] }}</div>
        </div>
        @endforeach
    </div>
</section>

{{-- Cara Kerja --}}
<section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-3xl font-extrabold text-gray-900 text-center mb-12">Bagaimana KOSERA Bekerja?</h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">
        @foreach([['no'=>'01','j'=>'Pemilik Daftarkan Kos','d'=>'Pemilik kos mendaftarkan propertinya dengan foto, harga, dan detail fasilitas yang lengkap.','w'=>'bg-blue-50','t'=>'text-blue-600'],['no'=>'02','j'=>'Pencari Kos Menemukan','d'=>'Pengguna mencari kos berdasarkan lokasi, harga, dan fasilitas. Bisa dibandingkan langsung!','w'=>'bg-green-50','t'=>'text-green-600'],['no'=>'03','j'=>'Langsung Hubungi','d'=>'Kontak pemilik kos langsung via WhatsApp. Proses cepat tanpa perantara.','w'=>'bg-purple-50','t'=>'text-purple-600']] as $l)
        <div class="text-center">
            <div class="w-16 h-16 {{ $l['w'] }} rounded-2xl mx-auto flex items-center justify-center mb-4">
                <span class="{{ $l['t'] }} text-2xl font-black">{{ $l['no'] }}</span>
            </div>
            <h3 class="text-xl font-extrabold text-gray-900 mb-2">{{ $l['j'] }}</h3>
            <p class="text-gray-500 text-sm leading-relaxed">{{ $l['d'] }}</p>
        </div>
        @endforeach
    </div>
</section>

{{-- CTA --}}
<section class="bg-gray-100 py-14 text-center px-4">
    <h2 class="text-2xl font-extrabold text-gray-900 mb-3">Siap Bergabung dengan KOSERA?</h2>
    <p class="text-gray-500 mb-6">Mulai cari kos impianmu sekarang, gratis!</p>
    <a href="{{ route('kos.cari') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-bold px-8 py-4 rounded-2xl text-base transition-colors shadow-md">
        Cari Kos Sekarang
    </a>
</section>

@endsection
