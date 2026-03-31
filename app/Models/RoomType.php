<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = [
        'title',
        'details',
    ];

    public function rooms()
    {
        return $this->hasMany(Room::class);
    }
}
