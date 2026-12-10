<?php

namespace App\Http\Controllers;

use App\Models\Penghuni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PenghuniController extends Controller
{
    // Pastikan hanya pemilik yang login yang bisa akses
    private function pemilikId(): int
    {
        return Auth::guard('pemilik')->id();
    }

    private function getDaftarKamar(): array
    {
        return ['A-01'=>'Kamar A-01','A-02'=>'Kamar A-02','B-01'=>'Kamar B-01','B-02'=>'Kamar B-02','C-01'=>'Kamar C-01'];
    }

    private function validasiForm(bool $isCreate = true): array
    {
        return [
            'rules' => [
                'kamar'       => 'required|string',
                'nama'        => 'required|string|min:3|max:100',
                'whatsapp'    => ['required', 'string', 'regex:/^(08|62)[0-9]{8,12}$/'],
                'harga'       => 'required|numeric|min:100000',
                'jatuh_tempo' => 'required|date' . ($isCreate ? '|after_or_equal:today' : ''),
            ],
            'messages' => [
                'kamar.required'             => 'Kamar wajib dipilih.',
                'nama.required'              => 'Nama lengkap wajib diisi.',
                'nama.min'                   => 'Nama minimal 3 karakter.',
                'whatsapp.required'          => 'Nomor WhatsApp wajib diisi.',
                'whatsapp.regex'             => 'Nomor harus diawali 08 atau 62, contoh: 081234567890.',
                'harga.required'             => 'Harga sewa wajib diisi.',
                'harga.min'                  => 'Harga sewa minimal Rp 100.000.',
                'jatuh_tempo.required'       => 'Tanggal jatuh tempo wajib diisi.',
                'jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh di masa lalu.',
            ],
        ];
    }

    // ── CREATE ─────────────────────────────────────────────────────
    public function create()
    {
        $daftarKamar = $this->getDaftarKamar();
        return view('penghuni.create', compact('daftarKamar'));
    }

    public function store(Request $request)
    {
        $v = $this->validasiForm(true);
        $validated = $request->validate($v['rules'], $v['messages']);

        Penghuni::create([
            'pemilik_id'  => $this->pemilikId(),
            'nomor_kamar' => $validated['kamar'],
            'nama'        => $validated['nama'],
            'whatsapp'    => $validated['whatsapp'],
            'harga'       => $validated['harga'],
            'jatuh_tempo' => $validated['jatuh_tempo'],
            'tgl_masuk'   => now()->toDateString(),
            'status_bayar'=> 'lunas',
        ]);

        return redirect()->route('pemilik.dashboard')
            ->with('success', "✅ Penghuni \"{$validated['nama']}\" berhasil ditambahkan ke Kamar {$validated['kamar']}!");
    }

    // ── EDIT ───────────────────────────────────────────────────────
    public function edit(int $id)
    {
        $penghuni = Penghuni::where('pemilik_id', $this->pemilikId())->findOrFail($id);
        $daftarKamar = $this->getDaftarKamar();
        return view('penghuni.edit', compact('penghuni', 'daftarKamar'));
    }

    public function update(Request $request, int $id)
    {
        $penghuni = Penghuni::where('pemilik_id', $this->pemilikId())->findOrFail($id);

        $v = $this->validasiForm(false);
        $validated = $request->validate($v['rules'], $v['messages']);

        $penghuni->update([
            'nomor_kamar' => $validated['kamar'],
            'nama'        => $validated['nama'],
            'whatsapp'    => $validated['whatsapp'],
            'harga'       => $validated['harga'],
            'jatuh_tempo' => $validated['jatuh_tempo'],
        ]);

        return redirect()->route('pemilik.dashboard')
            ->with('success', "✏️ Data penghuni \"{$penghuni->nama}\" berhasil diperbarui!");
    }

    // ── HAPUS ──────────────────────────────────────────────────────
    public function confirmDelete(int $id)
    {
        $penghuni = Penghuni::where('pemilik_id', $this->pemilikId())->findOrFail($id);
        return view('penghuni.konfirmasi-hapus', compact('penghuni'));
    }

    public function destroy(int $id)
    {
        $penghuni = Penghuni::where('pemilik_id', $this->pemilikId())->findOrFail($id);
        $nama  = $penghuni->nama;
        $penghuni->delete();

        return redirect()->route('pemilik.dashboard')
            ->with('success', "🗑️ Data penghuni \"{$nama}\" berhasil dihapus.");
    }

    // ── TANDAI LUNAS ───────────────────────────────────────────────
    public function tandaiLunas(int $id)
    {
        $penghuni = Penghuni::where('pemilik_id', $this->pemilikId())->findOrFail($id);
        $penghuni->update(['status_bayar' => 'lunas']);

        return redirect()->route('pemilik.dashboard')
            ->with('success', "💚 {$penghuni->nama} (Kamar {$penghuni->nomor_kamar}) berhasil ditandai LUNAS!");
    }
}
