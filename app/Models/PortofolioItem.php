<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortofolioItem extends Model
{
    protected $fillable = [
        'portofolio_id',
        'judul',
        'deskripsi',
        'url_youtube',
        'url_konten',
    ];

    public function portofolio()
    {
        return $this->belongsTo(Portofolio::class);
    }
}
