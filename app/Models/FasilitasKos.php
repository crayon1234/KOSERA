<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FasilitasKos extends Model
{
    protected $table = 'fasilitas_kos';

    protected $fillable = ['kos_id', 'nama', 'jenis'];

    public function kos()
    {
        return $this->belongsTo(Kos::class, 'kos_id');
    }
}
