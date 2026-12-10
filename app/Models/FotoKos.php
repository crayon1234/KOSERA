<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoKos extends Model
{
    protected $table = 'foto_kos';

    protected $fillable = ['kos_id', 'path', 'urutan'];

    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }

    public function getUrlAttribute(): string
    {
        if (str_starts_with($this->path, 'http://') || str_starts_with($this->path, 'https://')) {
            return $this->path;
        }

        return asset('storage/' . ltrim($this->path, '/'));
    }
}
