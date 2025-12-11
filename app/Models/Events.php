<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Events extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'date',
        'location',
        'event_pictures',
        'new_releases',
        'focus_products',
    ];

    protected $casts = [
        'event_pictures' => 'array',
    ];
}
