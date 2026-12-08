<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CategoryProduct extends Model
{
    protected $table = 'tbl_category_product';

    protected $primaryKey = 'category_id';

    protected $fillable = [
        'category_name',
        'slug_category_product',
        'category_desc',
        'category_product_keywords',
        'category_status',
    ];

    protected $casts = ['category_status' => 'boolean'];

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('category_status', true);
    }
}
