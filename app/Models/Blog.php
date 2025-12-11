<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Blog extends Model
{
    use HasSlug;
    protected $fillable = [
        'title',
        'author_name',
        'publication_date',
        'slug',
        'featured_image',
        'content',
        'meta_title',
        'meta_description',
        'tags',
        'summary',
        'status',
    ];

    protected $casts = [
        'tags' => 'array',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }
}
