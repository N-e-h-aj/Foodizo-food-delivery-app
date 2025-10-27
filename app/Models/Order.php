<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    //
    protected $fillable = ['user_id','phone_no','otp','delivery_id', 'menu_id','city','state', 'total_amount', 'status', 'payment_status', 'delivery_status', 'delivery_address'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function restaurant()
    {
        return $this->belongsTo(register_restaurant::class);
    }
   
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id');
    }
    
    public function delivery()
    {
        return $this->belongsTo(Rider::class);
    }

}
