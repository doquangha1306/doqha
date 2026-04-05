<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Product;

class Category extends Model
{
    use HasFactory;

    protected $table = '23810310144_categories';

    protected $fillable = ['name', 'slug', 'description', 'is_visible'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
