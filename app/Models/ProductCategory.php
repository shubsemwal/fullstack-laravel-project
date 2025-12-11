<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class ProductCategory extends Model
{   
    use HasSlug;

    protected $fillable = [
        'name',
        'priority',
        'slug',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'image',
        'main_category_id',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function subcategories()
    {
        return $this->hasMany(ProductSubCategory::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function mainCategory()
    {
        return $this->belongsTo(MainCategory::class);
    }

    public function product()
    {
        return $this->belongsToMany(Product::class);
    }

    public static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            $exists = self::where('main_category_id', $model->main_category_id)
                ->where('priority', $model->priority)
                ->where('id', '!=', $model->id)
                ->exists();

            if ($exists) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'priority' => ['This priority is already used in this main category.']
                ]);
            }
        });
    }
    
    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('priority');
        });
    }
}
