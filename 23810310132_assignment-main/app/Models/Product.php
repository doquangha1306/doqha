<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $table = '23810310144_products';

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'stock_quantity',
        'image_path',
        'status',
        'discount_percent',
        'brand_origin',
    ];

    public function setBrandOriginAttribute($value): void
    {
        $this->attributes['brand_origin'] = filled($value) ? Str::title(trim($value)) : null;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
