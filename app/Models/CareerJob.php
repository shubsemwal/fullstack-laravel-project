<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CareerJob extends Model
{
     protected $table = 'career_jobs';
     
    protected $fillable = [
        'title',
        'description',
        'type',
        'category',
        'department',
        'salary',
        'location',
        'experience',
        'about_role',
        'technologies',
        'job_responsibilities',
        'job_requirements',
        'is_active',
    ];
     protected $casts = [
        'is_active' => 'boolean',
    ];
}
