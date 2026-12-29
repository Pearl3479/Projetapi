<?php

namespace App\Models;

use App\Models\Category;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'nom',
        'description',
        'photo',
        'miniature',
        'prix',
        'reduction',
        'stock',
        'category_id'
    ];

    public function categorie():BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

}