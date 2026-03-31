<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = [
        'banners',
        'images',
    ];

    protected $casts = [
        'banners' => 'array',
        'images' => 'array',
    ];
}
