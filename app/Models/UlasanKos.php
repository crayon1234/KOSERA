<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UlasanKos extends Model
{
    protected $table = 'ulasan_kos';

    protected $fillable = ['kos_id', 'nama_pengulas', 'bintang', 'komentar'];

    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
