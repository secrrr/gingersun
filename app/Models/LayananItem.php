<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananItem extends Model
{
    protected $fillable = [
        'layanan_id',
        'gambar',
        'judul',
        'deskripsi',
    ];

    public function layanan()
    {
        return $this->belongsTo(Layanan::class);
    }   
}
