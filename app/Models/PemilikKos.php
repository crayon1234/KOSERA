<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PemilikKos extends Authenticatable
{
    use Notifiable;

    protected $table = 'pemilik_kos';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_wa',
        'foto',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    // Relasi: satu pemilik punya banyak kos
    public function kos()
    {
        return $this->hasMany(Kos::class, 'pemilik_id');
    }

    // Relasi: satu pemilik punya banyak penghuni
    public function penghuni()
    {
        return $this->hasMany(Penghuni::class, 'pemilik_id');
    }

    public function getFotoUrlAttribute(): string
    {
        if (empty($this->foto)) {
            return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama) . '&background=2563eb&color=fff&size=200';
        }

        if (str_starts_with($this->foto, 'http://') || str_starts_with($this->foto, 'https://')) {
            return $this->foto;
        }

        return asset('storage/' . ltrim($this->foto, '/'));
    }
}
