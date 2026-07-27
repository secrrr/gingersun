<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangItem extends Model
{
    protected $fillable = [
        'tentang_id',
        'angka',
        'deskripsi',
    ];

    public function tentang()
    {
        return $this->belongsTo(Tentang::class);
    }
}
