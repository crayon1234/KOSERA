<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;

class KosController extends Controller
{
    private const KOS_RELATIONS = [
        'fasilitasKamar',
        'fasilitasUmum',
        'foto',
        'ulasan',
        'pemilik',
    ];

    // ----------------------------------------------------------------
    // Halaman Beranda
    // ----------------------------------------------------------------
    public function beranda(): \Illuminate\View\View
    {
        $semuaKos = Kos::with(self::KOS_RELATIONS)->get();
        $kosPopuler = Kos::where('populer', true)
            ->with(self::KOS_RELATIONS)
            ->take(4)
            ->get();

        $kategoriHarga = [
            ['label' => 'Ekonomis',  'range' => 'Di bawah Rp 600.000',   'warna' => 'green',  'ikon' => '💚', 'slug' => 'murah'],
            ['label' => 'Menengah',  'range' => 'Rp 600.000 – 1.000.000','warna' => 'blue',   'ikon' => '💙', 'slug' => 'menengah'],
            ['label' => 'Premium',   'range' => 'Di atas Rp 1.000.000',  'warna' => 'purple', 'ikon' => '💜', 'slug' => 'premium'],
        ];

        $testimoni = [
            ['nama' => 'Andi Pratama',   'kota' => 'Malang',   'komentar' => 'Cari kos jadi super gampang! Dalam 10 menit sudah dapat 5 pilihan bagus.', 'bintang' => 5, 'foto' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&q=80'],
            ['nama' => 'Maya Kusuma',    'kota' => 'Surabaya', 'komentar' => 'Fitur bandingkan kos sangat membantu. Bisa lihat perbedaan harga dan fasilitas langsung.', 'bintang' => 5, 'foto' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=100&q=80'],
            ['nama' => 'Reza Firmansyah','kota' => 'Bandung',  'komentar' => 'Tombol WA langsung ke pemilik kos sangat praktis. Tidak perlu cari nomor dulu.', 'bintang' => 5, 'foto' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&q=80'],
        ];

        return view('beranda', compact('semuaKos', 'kosPopuler', 'kategoriHarga', 'testimoni'));
    }

    // ----------------------------------------------------------------
    // Hasil Pencarian
    // ----------------------------------------------------------------
    public function cari(Request $request): \Illuminate\View\View
    {
        $query = Kos::with(self::KOS_RELATIONS);

        // Filter lokasi
        if ($request->filled('lokasi')) {
            $lokasi = $request->lokasi;
            $query->where(function ($q) use ($lokasi) {
                $q->where('nama', 'like', "%{$lokasi}%")
                  ->orWhere('alamat', 'like', "%{$lokasi}%")
                  ->orWhere('kota', 'like', "%{$lokasi}%");
            });
        }

        // Filter tipe
        if ($request->filled('tipe')) {
            $query->tipe($request->tipe);
        }

        // Filter harga
        if ($request->filled('harga')) {
            $query->hargaRange($request->harga);
        }

        // Filter fasilitas (kamar & umum)
        if ($request->filled('fasilitas')) {
            foreach ((array) $request->fasilitas as $fasilitas) {
                $query->whereHas('fasilitas', function ($q) use ($fasilitas) {
                    $q->where('nama', 'like', "%{$fasilitas}%");
                });
            }
        }

        // Sort
        match ($request->get('sort', 'relevan')) {
            'harga_asc'  => $query->orderBy('harga', 'asc'),
            'harga_desc' => $query->orderBy('harga', 'desc'),
            'rating'     => $query->orderBy('rating', 'desc'),
            default      => $query->orderByDesc('populer')->orderByDesc('rating'),
        };

        $hasil = $query->get();

        return view('kos.cari', [
            'hasil'      => $hasil,
            'totalHasil' => $hasil->count(),
            'query'      => $request->all(),
        ]);
    }

    // ----------------------------------------------------------------
    // Detail Kos
    // ----------------------------------------------------------------
    public function detail(int $id): \Illuminate\View\View
    {
        $kos = Kos::with([
            'fasilitasKamar',
            'fasilitasUmum',
            'foto',
            'ulasan',
            'pemilik' => fn ($q) => $q->withCount('kos'),
        ])->findOrFail($id);

        // Rekomendasi kos lain (tipe sama, bukan diri sendiri)
        $rekomendasi = Kos::with(['fasilitasKamar', 'fasilitasUmum', 'foto'])
            ->where('id', '!=', $kos->id)
            ->where('tipe', $kos->tipe)
            ->take(3)
            ->get();

        return view('kos.detail', compact('kos', 'rekomendasi'));
    }

    // ----------------------------------------------------------------
    // Favorit
    // ----------------------------------------------------------------
    public function favorit(Request $request): \Illuminate\View\View
    {
        $favoriteIds = session('favorit', []);
        $kosFavorit = empty($favoriteIds)
            ? collect()
            : Kos::with(self::KOS_RELATIONS)
                ->whereIn('id', $favoriteIds)
                ->get();

        return view('kos.favorit', compact('kosFavorit'));
    }

    public function toggleFavorit(Request $request, int $id): \Illuminate\Http\RedirectResponse
    {
        Kos::findOrFail($id);

        $favoriteIds = session('favorit', []);

        if (in_array($id, $favoriteIds)) {
            $favoriteIds = array_values(array_diff($favoriteIds, [$id]));
            $pesan = 'Kos dihapus dari favorit.';
        } else {
            $favoriteIds[] = $id;
            $pesan = '❤️ Kos berhasil disimpan ke favorit!';
        }

        session(['favorit' => $favoriteIds]);

        return redirect()->back()->with('success', $pesan);
    }

    // ----------------------------------------------------------------
    // Bandingkan (maks 2 kos)
    // ----------------------------------------------------------------
    public function bandingkan(Request $request): \Illuminate\View\View
    {
        $bandingkanIds = session('bandingkan', []);
        $kosBandingkan = empty($bandingkanIds)
            ? collect()
            : Kos::with(self::KOS_RELATIONS)
                ->whereIn('id', $bandingkanIds)
                ->get()
                ->values();

        return view('kos.bandingkan', compact('kosBandingkan'));
    }

    public function toggleBandingkan(Request $request, int $id): \Illuminate\Http\RedirectResponse
    {
        Kos::findOrFail($id);

        $ids = session('bandingkan', []);

        if (in_array($id, $ids)) {
            $ids = array_values(array_diff($ids, [$id]));
            $pesan = 'Kos dihapus dari daftar bandingkan.';
        } else {
            if (count($ids) >= 2) {
                return redirect()->back()->with('error', 'Maksimal 2 kos yang bisa dibandingkan. Hapus salah satu terlebih dahulu.');
            }
            $ids[] = $id;
            $pesan = '⚖️ Kos ditambahkan ke daftar bandingkan!';
        }

        session(['bandingkan' => $ids]);

        return redirect()->back()->with('success', $pesan);
    }

    public function hapusBandingkan(Request $request): \Illuminate\Http\RedirectResponse
    {
        session(['bandingkan' => []]);
        return redirect()->route('kos.bandingkan')->with('success', 'Daftar perbandingan dikosongkan.');
    }

    // ----------------------------------------------------------------
    // Tentang & Kontak
    // ----------------------------------------------------------------
    public function tentang(): \Illuminate\View\View
    {
        return view('publik.tentang');
    }

    public function kontak(): \Illuminate\View\View
    {
        return view('publik.kontak');
    }

    public function kirimPesan(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'nama'  => 'required|string|min:2',
            'email' => 'required|email',
            'pesan' => 'required|string|min:10',
        ], [
            'nama.required'  => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min'      => 'Pesan minimal 10 karakter.',
        ]);

        // TODO (backend): kirim email / simpan ke DB

        return redirect()->route('kontak')->with('success', '✅ Pesan berhasil dikirim! Kami akan membalas dalam 1x24 jam.');
    }
}
