<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

      protected $table = 'order_items';
    protected $primaryKey = 'order_item_id';

    // Fields that are mass assignable
    protected $fillable = [
        'order_id',
        'rest_id',
        'item_id',
        'quantity',
        'price',
    ];

    /**
     * The order this item belongs to.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * The menu item this order item refers to.
     */
    public function menuItem()
    {
       return $this->belongsTo(Menu::class, 'item_id', 'id'); 
    
    }
    public function restaurant()
    {
       return $this->belongsTo(register_restaurant::class, 'rest_id', 'id'); 
    
    }
    public function menuItems()
    {
        return $this->hasMany(menu::class, 'id', 'item_id');
    }
}
