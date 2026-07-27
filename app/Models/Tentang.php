<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tentang extends Model
{
    protected $fillable = [
        'label',
        'judul',
        'deskripsi',
    ];

    public function tentangItems()
    {
        return $this->hasMany(TentangItem::class);
    }
}
