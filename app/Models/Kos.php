<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kos extends Model
{
    protected $table = 'kos';

    protected $fillable = [
        'pemilik_id',
        'nama',
        'slug',
        'alamat',
        'kota',
        'harga',
        'tipe',
        'rating',
        'total_ulasan',
        'jarak',
        'luas_kamar',
        'tersedia',
        'foto_utama',
        'kategori_harga',
        'populer',
    ];

    protected $casts = [
        'tersedia' => 'boolean',
        'populer'  => 'boolean',
        'rating'   => 'float',
        'harga'    => 'integer',
    ];

    // Auto-generate slug dari nama
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($kos) {
            if (empty($kos->slug)) {
                $kos->slug = Str::slug($kos->nama) . '-' . Str::random(5);
            }
        });
    }

    // Relasi
    public function pemilik()
    {
        return $this->belongsTo(PemilikKos::class, 'pemilik_id');
    }

    public function fasilitas()
    {
        return $this->hasMany(FasilitasKos::class, 'kos_id');
    }

    public function fasilitasKamar()
    {
        return $this->hasMany(FasilitasKos::class, 'kos_id')->where('jenis', 'kamar');
    }

    public function fasilitasUmum()
    {
        return $this->hasMany(FasilitasKos::class, 'kos_id')->where('jenis', 'umum');
    }

    public function foto()
    {
        return $this->hasMany(FotoKos::class, 'kos_id')->orderBy('urutan');
    }

    public function ulasan()
    {
        return $this->hasMany(UlasanKos::class, 'kos_id')->latest();
    }

    // Helper: kategori harga otomatis dari nilai harga
    public function setHargaAttribute($value)
    {
        $this->attributes['harga'] = $value;
        if ($value < 600000) {
            $this->attributes['kategori_harga'] = 'murah';
        } elseif ($value <= 1000000) {
            $this->attributes['kategori_harga'] = 'menengah';
        } else {
            $this->attributes['kategori_harga'] = 'premium';
        }
    }

    // Helper: URL foto utama (support URL eksternal maupun file di storage/public)
    public function getFotoUtamaUrlAttribute(): string
    {
        if (empty($this->foto_utama)) {
            return 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=800&q=80';
        }

        if (str_starts_with($this->foto_utama, 'http://') || str_starts_with($this->foto_utama, 'https://')) {
            return $this->foto_utama;
        }

        return asset('storage/' . ltrim($this->foto_utama, '/'));
    }

    // Helper: daftar peraturan default berdasarkan tipe kos
    public function getPeraturanAttribute(): array
    {
        return match ($this->tipe) {
            'Putri' => [
                'boleh'    => ['Bawa kendaraan roda dua', 'Menggunakan dapur bersama', 'Tamu perempuan masuk siang hari'],
                'dilarang' => ['Merokok di area kos', 'Membawa tamu laki-laki ke kamar', 'Pulang lewat jam 22.00'],
            ],
            'Putra' => [
                'boleh'    => ['Bawa kendaraan roda dua', 'Memasak di dapur bersama', 'Tamu masuk siang hari'],
                'dilarang' => ['Merokok di dalam kamar', 'Membawa hewan peliharaan', 'Kebisingan lewat jam 23.00'],
            ],
            default => [
                'boleh'    => ['Bawa kendaraan roda dua', 'Memasak di dapur bersama', 'Tamu masuk dengan konfirmasi'],
                'dilarang' => ['Merokok di dalam kamar', 'Membawa hewan peliharaan', 'Kebisingan lewat jam 23.00'],
            ],
        };
    }

    // Scope: filter berdasarkan tipe
    public function scopeTipe($query, $tipe)
    {
        return $query->where('tipe', ucfirst(strtolower($tipe)));
    }

    // Scope: hanya yang tersedia
    public function scopeTersedia($query)
    {
        return $query->where('tersedia', true);
    }

    // Scope: filter harga range
    public function scopeHargaRange($query, $bucket)
    {
        return match ($bucket) {
            '0-500000'        => $query->where('harga', '<=', 500000),
            '500000-1000000'  => $query->whereBetween('harga', [500000, 1000000]),
            '1000000-1500000' => $query->whereBetween('harga', [1000000, 1500000]),
            '1000000-up'      => $query->where('harga', '>', 1000000),
            '1500000-up'      => $query->where('harga', '>=', 1500000),
            default           => $query,
        };
    }
}
