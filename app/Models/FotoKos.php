<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoKos extends Model
{
    protected $table = 'foto_kos';

    protected $fillable = ['kos_id', 'path', 'urutan'];

    // URL foto — langsung pakai path (bisa URL eksternal atau storage)
    public function getUrlAttribute(): string
    {
        return $this->path;
    }

    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
