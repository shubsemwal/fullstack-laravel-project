<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ServiceItem extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'parent_id',
        'level',
        'menu_type',
        'order',
        'is_active',
        'description',
        'icon',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->name);
            }
        });
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ServiceItem::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(ServiceItem::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('order');
    }

    // Get all nested children
    public function allChildren(): HasMany
    {
        return $this->children()->with('children');
    }
}