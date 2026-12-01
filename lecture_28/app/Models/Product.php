<?php

namespace App\Models;
use App\Models\Category;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['title', 'description', 'stock', 'category_id'];

    public function category(): object
    {
        return $this->belongsTo(Category::class);
    }
}
