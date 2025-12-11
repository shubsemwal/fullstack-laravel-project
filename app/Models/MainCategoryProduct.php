<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class MainCategoryProduct extends Pivot
{
    protected $fillable = [
        'main_category_id',
        'product_id',
    ];
}
