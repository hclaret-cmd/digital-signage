<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Screen extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'playlist_id',
        'is_active',
    ];
}