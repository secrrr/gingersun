<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'logo',
        'url_facebook',
        'url_instagram',
        'url_twitter',
        'url_tiktok',
    ];
}
