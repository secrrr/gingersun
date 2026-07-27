<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestimoniItem extends Model
{
    protected $fillable = [
        'testimoni_id',
        'jumlah_bintang',
        'deskripsi',
        'nama_testimoni',
        'jabatan',
    ];

    public function testimoni()
    {
        return $this->belongsTo(Testimoni::class);
    }
}
