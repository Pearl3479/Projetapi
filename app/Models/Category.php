<?php

namespace App\Models;

use App\Models\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    //Colonnes autorisées pour l'écriture
    protected $fillable = [
        'nom',
        'icon'
    ];

    //Une catégorie peut avoir plusieurs produits (Relation plusieurs à plusieurs)
    public function products():HasMany
    {
        return $this->hasMany(Product::class);
    }
}