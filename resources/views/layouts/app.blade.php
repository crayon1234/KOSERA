@use('Illuminate\Support\Facades\Auth')
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="KOSERA - Kost Search Recommendation App">
    <title>@yield('title', 'KOSERA – Cari Kos Terbaik')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased flex flex-col min-h-screen">

{{-- ===================== NAVBAR ===================== --}}
<header class="bg-white shadow-sm sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">

        {{-- Logo --}}
        <a href="{{ route('beranda') }}" class="flex items-center gap-2 group shrink-0">
            <div class="w-8 h-8 bg-primary-600 rounded-lg flex items-center justify-center shadow">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h4a1 1 0 001-1v-3h2v3a1 1 0 001 1h4a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                </svg>
            </div>
            <span class="text-xl font-bold text-primary-600 group-hover:text-primary-700 transition-colors">KOSERA</span>
        </a>

        @php $isPemilik = request()->is('pemilik/*'); @endphp

        @if($isPemilik)
        {{-- ── Navbar Pemilik ── --}}
        <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-500">
            <a href="{{ route('pemilik.dashboard') }}"
               class="hover:text-primary-600 transition-colors {{ request()->routeIs('pemilik.dashboard') ? 'text-primary-600 font-semibold' : '' }}">
               Dashboard
            </a>
            <a href="{{ route('pemilik.penghuni.create') }}"
               class="hover:text-primary-600 transition-colors {{ request()->routeIs('pemilik.penghuni.*') ? 'text-primary-600 font-semibold' : '' }}">
               Kelola Penghuni
            </a>
            <a href="{{ route('beranda') }}" class="hover:text-primary-600 transition-colors">
               Lihat Situs Publik
            </a>
        </div>
        <div class="flex items-center gap-3">
            <span class="hidden sm:block text-sm text-gray-500 font-medium">
                {{ Auth::guard('pemilik')->user()->nama ?? '' }}
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="inline-flex items-center gap-2 bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-600 text-sm font-semibold px-4 py-2 rounded-lg transition-colors duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    Logout
                </button>
            </form>
        </div>

        @else
        {{-- ── Navbar Publik ── --}}
        <div class="hidden md:flex items-center gap-6 text-sm font-medium text-gray-500">
            <a href="{{ route('beranda') }}"
               class="hover:text-primary-600 transition-colors {{ request()->routeIs('beranda') ? 'text-primary-600 font-semibold' : '' }}">
               Beranda
            </a>
            <a href="{{ route('kos.cari') }}"
               class="hover:text-primary-600 transition-colors {{ request()->routeIs('kos.cari') ? 'text-primary-600 font-semibold' : '' }}">
               Cari Kos
            </a>
            <a href="{{ route('tentang') }}"
               class="hover:text-primary-600 transition-colors {{ request()->routeIs('tentang') ? 'text-primary-600 font-semibold' : '' }}">
               Tentang
            </a>
            <a href="{{ route('kontak') }}"
               class="hover:text-primary-600 transition-colors {{ request()->routeIs('kontak') ? 'text-primary-600 font-semibold' : '' }}">
               Kontak
            </a>
        </div>

        <div class="flex items-center gap-2">
            {{-- Favorit --}}
            <a href="{{ route('kos.favorit') }}"
               class="relative inline-flex items-center gap-1.5 {{ request()->routeIs('kos.favorit') ? 'text-red-500' : 'text-gray-500 hover:text-red-500' }} transition-colors px-2 py-2 rounded-lg hover:bg-red-50"
               title="Favorit Saya">
                <svg class="w-5 h-5" fill="{{ request()->routeIs('kos.favorit') ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                </svg>
                @if(count(session('favorit', [])) > 0)
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center">
                        {{ count(session('favorit', [])) }}
                    </span>
                @endif
            </a>
            {{-- Bandingkan --}}
            <a href="{{ route('kos.bandingkan') }}"
               class="relative inline-flex items-center gap-1.5 {{ request()->routeIs('kos.bandingkan') ? 'text-primary-600' : 'text-gray-500 hover:text-primary-600' }} transition-colors px-2 py-2 rounded-lg hover:bg-primary-50"
               title="Bandingkan Kos">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                @if(count(session('bandingkan', [])) > 0)
                    <span class="absolute -top-0.5 -right-0.5 w-4 h-4 bg-primary-600 text-white text-xs font-bold rounded-full flex items-center justify-center">
                        {{ count(session('bandingkan', [])) }}
                    </span>
                @endif
            </a>
            {{-- Login / Dashboard Pemilik --}}
            <a href="{{ route('pemilik.dashboard') }}"
               class="hidden sm:inline-flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white text-sm font-semibold px-4 py-2 rounded-lg shadow-sm transition-colors duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                {{ Auth::guard('pemilik')->check() ? Auth::guard('pemilik')->user()->nama : 'Login Pemilik' }}
            </a>
        </div>
        @endif

    </nav>
</header>
{{-- =================== END NAVBAR =================== --}}

{{-- Flash Messages --}}
@if(session('success'))
    <div class="bg-green-500 text-white text-center py-3 px-4 text-sm font-semibold flex items-center justify-center gap-2">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="bg-red-500 text-white text-center py-3 px-4 text-sm font-semibold flex items-center justify-center gap-2">
        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        {{ session('error') }}
    </div>
@endif

<main class="flex-1">@yield('content')</main>

{{-- ===================== FOOTER ==================== --}}
<footer class="bg-gray-900 text-gray-300 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-10">

            <div class="md:col-span-1">
                <div class="flex items-center gap-2 mb-4">
                    <div class="w-8 h-8 bg-primary-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h4a1 1 0 001-1v-3h2v3a1 1 0 001 1h4a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                        </svg>
                    </div>
                    <span class="text-white font-bold text-xl">KOSERA</span>
                </div>
                <p class="text-sm text-gray-400 leading-relaxed">
                    Platform pencarian kos terpercaya. Temukan hunian nyaman sesuai budget dan kebutuhan Anda.
                </p>
                <div class="flex items-center gap-3 mt-4">
                    <a href="#" class="w-9 h-9 bg-gray-700 hover:bg-primary-600 rounded-lg flex items-center justify-center transition-colors" title="Instagram">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="#" class="w-9 h-9 bg-gray-700 hover:bg-green-600 rounded-lg flex items-center justify-center transition-colors" title="WhatsApp">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 32 32"><path d="M16.003 2.667C8.639 2.667 2.667 8.638 2.667 16c0 2.354.62 4.661 1.797 6.688L2.667 29.333l6.854-1.77A13.272 13.272 0 0016.003 29.333C23.365 29.333 29.333 23.361 29.333 16S23.365 2.667 16.003 2.667z"/></svg>
                    </a>
                </div>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Pencari Kos</h3>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="{{ route('kos.cari') }}" class="hover:text-white transition-colors">Cari Kos</a></li>
                    <li><a href="{{ route('kos.cari', ['tipe' => 'putra']) }}" class="hover:text-white transition-colors">Kos Putra</a></li>
                    <li><a href="{{ route('kos.cari', ['tipe' => 'putri']) }}" class="hover:text-white transition-colors">Kos Putri</a></li>
                    <li><a href="{{ route('kos.cari', ['tipe' => 'campur']) }}" class="hover:text-white transition-colors">Kos Campur</a></li>
                    <li><a href="{{ route('kos.favorit') }}" class="hover:text-white transition-colors">Favorit Saya</a></li>
                    <li><a href="{{ route('kos.bandingkan') }}" class="hover:text-white transition-colors">Bandingkan Kos</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Pemilik Kos</h3>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="{{ route('pemilik.dashboard') }}" class="hover:text-white transition-colors">Dashboard</a></li>
                    <li><a href="{{ route('pemilik.penghuni.create') }}" class="hover:text-white transition-colors">Tambah Penghuni</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-white font-semibold mb-4 text-sm uppercase tracking-wide">Perusahaan</h3>
                <ul class="space-y-2 text-sm text-gray-400">
                    <li><a href="{{ route('tentang') }}" class="hover:text-white transition-colors">Tentang KOSERA</a></li>
                    <li><a href="{{ route('kontak') }}" class="hover:text-white transition-colors">Hubungi Kami</a></li>
                </ul>
                <div class="mt-5 space-y-2 text-sm text-gray-400">
                    <p class="flex items-center gap-2"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>info@kosera.id</p>
                    <p class="flex items-center gap-2"><svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>+62 812-3456-7890</p>
                </div>
            </div>

        </div>
        <div class="border-t border-gray-800 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
            <p>&copy; {{ date('Y') }} KOSERA. Semua hak dilindungi.</p>
            <p>Dibuat dengan ❤️ untuk pencari kos Indonesia</p>
        </div>
    </div>
</footer>

@stack('scripts')
</body>
</html>
