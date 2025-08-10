<?php

namespace App\Models;

use App\Models\Image ; 
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $fillable = [
        'name', 'category', 'price', 'sale', 'count'
    ];

    public function image(){    
        return $this->hasMany(Image::class);
    }

}
