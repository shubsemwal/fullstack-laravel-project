<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ProductCategoryProduct extends Pivot
{
    protected $fillable = [
        'product_category_id',
        'product_id',
    ];
}
