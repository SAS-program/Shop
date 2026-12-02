<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category', 'subcategory', 'image', 'name', 
        'manufacturer', 'description', 'composition', 'price'
    ];

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // Суммарное количество по всем размерам модели
    public function getTotalStockAttribute()
    {
        return $this->variants->sum('stock');
    }
}

