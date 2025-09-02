<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverPayment extends Model
{
    use HasFactory;

    protected $guarded = ['id'];
    public function driver()
    {
        return $this->belongsTo(User::class, 'delivery_driver_id', 'id');
    }
}
