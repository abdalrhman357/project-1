<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $guarded = ['id'];
    public function order_items()
    {
        return $this->hasMany(OrderItem::class, 'item_order_id');
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'order_customer_id');
    }
    public function reservation()
    {
        return $this->hasOne(Reservation::class);
    }
    public function points()
    {
        return $this->hasOne(Point::class);
    }
}
