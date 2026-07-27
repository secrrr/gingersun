<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'label',
        'deskripsi',
    ];

    public function layananItems()
    {
        return $this->hasMany(LayananItem::class);
    }
}
