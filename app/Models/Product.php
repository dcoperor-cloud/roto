<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'price',
        'mrp',
        'small_description',
        'description',
        'specification',
        'image',
        'images',
        'specification_image',
        'is_new_arrival',
    ];

    protected $casts = [
        'images' => 'array',
        'price' => 'decimal:2',
        'mrp' => 'decimal:2',
        'is_new_arrival' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }
}
