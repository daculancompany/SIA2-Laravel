<?php

// app/Models/Category.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'parent_id'];

    // The Parent: Moves UP the tree (e.g., Laptops -> Electronics)
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // The Children: Moves DOWN the tree (e.g., Electronics -> Laptops, Phones)
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Link to Products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}