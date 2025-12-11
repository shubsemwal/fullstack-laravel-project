<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_name',
        'certificate_file',
        'category',
        'certificate_validity',
        'is_lifetime',
    ];

    protected $casts = [
        'certificate_validity' => 'date',
        'is_lifetime' => 'boolean',
    ];
}
