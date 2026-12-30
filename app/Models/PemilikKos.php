<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class PemilikKos extends Authenticatable
{
    use Notifiable;

    protected $table = 'pemilik_kos';

    protected $fillable = ['nama', 'email', 'password', 'no_wa', 'foto'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    // Foto profil pemilik — fallback ke avatar default
    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ?? 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=200&q=80';
    }

    // Relasi
    public function kos()
    {
        return $this->hasMany(Kos::class, 'pemilik_id');
    }

    public function penghuni()
    {
        return $this->hasMany(Penghuni::class, 'pemilik_id');
    }
}
