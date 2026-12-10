<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function pemilikId(): int
    {
        return Auth::guard('pemilik')->id();
    }

    public function index()
    {
        $pemilikId = $this->pemilikId();

        $kamar = Penghuni::where('pemilik_id', $pemilikId)
            ->orderBy('nomor_kamar')
            ->get();

        $totalKamar     = $kamar->count();
        $totalLunas     = $kamar->where('status_bayar', 'lunas')->count();
        $totalNunggak   = $kamar->where('status_bayar', 'nunggak')->count();
        $totalPemasukan = $kamar->where('status_bayar', 'lunas')->sum('harga');

        return view('dashboard', compact(
            'kamar',
            'totalKamar',
            'totalLunas',
            'totalNunggak',
            'totalPemasukan'
        ));
    }

    public function show(int $id)
    {
        $kamar = Penghuni::where('pemilik_id', $this->pemilikId())->findOrFail($id);
        return view('kamar.detail', compact('kamar'));
    }
}
