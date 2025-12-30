<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CareerJob extends Model
{
    protected $table = 'career_jobs';
    protected $fillable = [
        'title',
        'slug',
        'description',
        'type',
        'category',
        'department',
        'salary',
        'location',
        'experience',
        'about_role',
        'technologies',
        'responsibilities',
        'requirements',
        'is_active',
    ];
    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($job) {
            if (empty($job->slug)) {
                $slug = Str::slug($job->title);

                $exists = static::where('slug', $slug)->exists();
                if ($exists) {
                    $job->slug = $slug . '-' . now()->timestamp;
                } else {
                    $job->slug = $slug;
                }
            }
        });
    }
}
