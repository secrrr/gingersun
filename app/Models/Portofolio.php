<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portofolio extends Model
{
    protected $fillable = [
        'label',
        'judul',
    ];

    public function portofolioItems()
    {
        return $this->hasMany(PortofolioItem::class);
    }
}
