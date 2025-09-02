<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
  use HasFactory;

  protected $fillable = ['category_name', 'category_description', 'category_photo', 'category_dishes_count'];

  public function dishes()
  {
    return $this->hasMany(Dish::class);
  }
}
