<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['name', 'brand', 'category_id', 'price', 'specs'];

    // Casting specs to an array so Laravel handles the JSON automatically
    protected $casts = [
        'specs' => 'array',
    ];

    // Link back to Category (The Taxonomy link)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
