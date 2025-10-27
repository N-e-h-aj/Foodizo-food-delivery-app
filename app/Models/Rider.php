<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rider extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'vehicle',
        'id_document',
        'license_document',
        'vehicle_document',
        'status',
        'availability',
        'last_active_at',
       'house_name',     // Address fields
        'building_name/society',
        'area',
        'city'
    ];

    // Relation: Rider has many orders
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
    // Relation: optional - user account info
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
// 
?>