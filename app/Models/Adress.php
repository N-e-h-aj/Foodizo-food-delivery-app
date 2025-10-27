<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Adress extends Model
{
    //
    protected $fillable = [
        'user_id',
        'shop_no',
        'building_no',
        'area',
        'city'
    ];
}
