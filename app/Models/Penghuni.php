<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghuni extends Model
{
    protected $table = 'penghuni';

    protected $fillable = [
        'pemilik_id',
        'nomor_kamar',
        'nama',
        'whatsapp',
        'harga',
        'jatuh_tempo',
        'status_bayar',
        'tgl_masuk',
    ];

    protected $casts = [
        'jatuh_tempo' => 'date',
        'tgl_masuk'   => 'date',
        'harga'       => 'integer',
    ];

    // Relasi
    public function pemilik()
    {
        return $this->belongsTo(PemilikKos::class, 'pemilik_id');
    }

    // Scope: filter status bayar
    public function scopeLunas($query)
    {
        return $query->where('status_bayar', 'lunas');
    }

    public function scopeNunggak($query)
    {
        return $query->where('status_bayar', 'nunggak');
    }

    // Hitung berapa hari nunggak dari jatuh tempo
    public function getTunggakanHariAttribute(): int
    {
        if ($this->status_bayar === 'lunas') return 0;
        return max(0, (int) $this->jatuh_tempo->startOfDay()->diffInDays(now()->startOfDay(), false));
    }

    // Format jatuh tempo dalam Bahasa Indonesia
    public function getJatuhTempoFormatAttribute(): string
    {
        return $this->jatuh_tempo->locale('id')->translatedFormat('d F Y');
    }
}
