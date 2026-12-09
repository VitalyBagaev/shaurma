<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'categorie_id',
        'name',
        'counts',
        'price',
        'photo',
    ];
    public function categorie()
    {
        return $this->belongsTo(Category::class );
    }
}
