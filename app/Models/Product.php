<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Product extends Model
{   
    use HasSlug;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'hardware_info',
        'manual_url',
        'images', 
        'datasheet_url',
        'image_url',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'is_active',
        'category_id',
        'sub_category_id',
        'main_category_id'
    ];

    protected $casts = [
        'images' => 'array', 
        'is_active' => 'boolean',
    ];
    
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function subcategory()
    {
        return $this->belongsTo(ProductSubCategory::class, 'sub_category_id');
    }

    public function attributes()
    {
        return $this->hasMany(ProductAttribute::class);
    }

    public function mainCategory()
    {
        return $this->belongsTo(MainCategory::class, 'main_category_id');
    }

    public function mainCategories()
    {
        return $this->belongsToMany(MainCategory::class)
            ->using(MainCategoryProduct::class);
    }

    public function categories()
    {
        return $this->belongsToMany(ProductCategory::class, 'product_category_product')
            ->using(ProductCategoryProduct::class);
    }

    public function subcategories()
    {
        return $this->belongsToMany(ProductSubCategory::class, 'product_sub_category_product');
    }

    // Direct relations to pivot models
    public function mainCategoryProducts()
    {
        return $this->hasMany(MainCategoryProduct::class, 'product_id');
    }

    public function productCategoryProducts()
    {
        return $this->hasMany(ProductCategoryProduct::class, 'product_id');
    }
}
