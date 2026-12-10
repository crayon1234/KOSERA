@extends('layouts.app')
@section('title', 'Hubungi Kami – KOSERA')

@section('content')

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-14">

    <div class="text-center mb-12">
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900">Hubungi <span class="text-primary-600">Kami</span></h1>
        <p class="text-gray-500 mt-3 max-w-xl mx-auto">Ada pertanyaan atau masukan? Kami siap membantu Anda.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-5 gap-10">

        {{-- Form --}}
        <div class="lg:col-span-3 bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
            <h2 class="text-xl font-extrabold text-gray-900 mb-6">Kirim Pesan</h2>
            <form action="{{ route('kontak.kirim') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <div class="flex flex-col gap-1.5">
                    <label for="nama" class="text-sm font-semibold text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}"
                        placeholder="Nama Anda"
                        class="px-4 py-3 border-2 rounded-xl text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                               {{ $errors->has('nama') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                    @error('nama')<p class="text-red-500 text-xs font-medium">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-sm font-semibold text-gray-700">Email <span class="text-red-500">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        placeholder="email@contoh.com"
                        class="px-4 py-3 border-2 rounded-xl text-gray-800 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                               {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">
                    @error('email')<p class="text-red-500 text-xs font-medium">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="subjek" class="text-sm font-semibold text-gray-700">Subjek</label>
                    <select id="subjek" name="subjek"
                        class="px-4 py-3 border-2 border-gray-200 bg-gray-50 rounded-xl text-gray-700 text-sm focus:outline-none focus:ring-2 focus:ring-primary-500 transition cursor-pointer">
                        <option value="">Pilih subjek...</option>
                        <option value="pertanyaan" {{ old('subjek') === 'pertanyaan' ? 'selected' : '' }}>Pertanyaan Umum</option>
                        <option value="laporan" {{ old('subjek') === 'laporan' ? 'selected' : '' }}>Laporan Masalah</option>
                        <option value="kerjasama" {{ old('subjek') === 'kerjasama' ? 'selected' : '' }}>Kerjasama</option>
                        <option value="lainnya" {{ old('subjek') === 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="pesan" class="text-sm font-semibold text-gray-700">Pesan <span class="text-red-500">*</span></label>
                    <textarea id="pesan" name="pesan" rows="5"
                        placeholder="Tulis pesan Anda di sini..."
                        class="px-4 py-3 border-2 rounded-xl text-gray-800 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent transition
                               {{ $errors->has('pesan') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }}">{{ old('pesan') }}</textarea>
                    @error('pesan')<p class="text-red-500 text-xs font-medium">{{ $message }}</p>@enderror
                </div>

                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 bg-primary-600 hover:bg-primary-700 active:scale-[0.98]
                           text-white font-bold text-base py-4 rounded-2xl shadow-md transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Pesan
                </button>
            </form>
        </div>

        {{-- Info Kontak --}}
        <div class="lg:col-span-2 flex flex-col gap-5">
            @foreach([
                ['ikon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z','j'=>'Email','v'=>'info@kosera.id','w'=>'bg-primary-50','t'=>'text-primary-600'],
                ['ikon'=>'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z','j'=>'WhatsApp','v'=>'+62 812-3456-7890','w'=>'bg-green-50','t'=>'text-green-600'],
                ['ikon'=>'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z','j'=>'Alamat','v'=>'Jl. Contoh No. 123, Jakarta Selatan 12345','w'=>'bg-yellow-50','t'=>'text-yellow-600'],
                ['ikon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z','j'=>'Jam Kerja','v'=>'Senin – Jumat, 09.00 – 17.00 WIB','w'=>'bg-purple-50','t'=>'text-purple-600'],
            ] as $info)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 flex items-start gap-4">
                <div class="w-11 h-11 {{ $info['w'] }} rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 {{ $info['t'] }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $info['ikon'] }}"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-semibold uppercase tracking-wide">{{ $info['j'] }}</p>
                    <p class="text-gray-800 font-semibold text-sm mt-0.5">{{ $info['v'] }}</p>
                </div>
            </div>
            @endforeach

            <div class="bg-primary-50 border border-primary-200 rounded-2xl p-5">
                <p class="text-primary-800 text-sm font-semibold mb-1">⚡ Respons Cepat</p>
                <p class="text-primary-600 text-sm leading-relaxed">Kami biasanya membalas pesan dalam <strong>1×24 jam</strong> di hari kerja.</p>
            </div>
        </div>

    </div>
</div>

@endsection
