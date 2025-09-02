<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dish extends Model
{
    use HasFactory;

    protected $fillable = ['dish_name', 'dish_description', 'dish_price', 'dish_photo', 'dish_quantity', 'dish_serves', 'category_id'];
    public function categories()
    {
        return $this->belongsTo(Category::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class, 'dish_id');
    }

}
