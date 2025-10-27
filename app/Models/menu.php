<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class menu extends Model
{
    //
    protected $fillable = ['rest_id','category_id', 'cuisine', 'course','user_id', 'name', 'description', 'price', 'is_available', 'is_veg', 'image_url'];

public function cartItems()
{
    return $this->hasMany(Cart::class);
}
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function restaurant()
    {
        return $this->belongsTo(register_restaurant::class, 'rest_id');
    }
    
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
