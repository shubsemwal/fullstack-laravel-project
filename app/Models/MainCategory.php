<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use App\Models\ProductCategory;


class MainCategory extends Model
{
    use HasSlug;
    protected $fillable = [
        'name',
        'priority',
        'slug',
        'seo_title',
        'seo_description',
        'seo_keywords',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function productCategories()
    {
        return $this->hasMany(ProductCategory::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'main_category_id');
    }

    public function subCategories(){
        return $this->hasMany(ProductSubCategory::class, 'main_category_id');
    }

    public function product()
    {
        return $this->belongsToMany(Product::class);
    }
     
    protected static function booted()
    {
        static::addGlobalScope('ordered', function ($query) {
            $query->orderBy('priority');
        });
    }
}
