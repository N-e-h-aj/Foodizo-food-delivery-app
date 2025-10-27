<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class register_restaurant extends Model
{
    //
    protected $fillable = [
        'user_id',
        'owner_name',
        'rest_name',
        'mobile_no',
        'rest_mobile_no',
        'adress_id',
        'pan_no',
        'gst_no',
        'pan_doc',
        'fssai_no',
        'fssai_doc',
        'menu_img',
        'profile_img',
        'acc_no',
        'ifsc_no',
        'verified',
        'open_time',
        'close_time'
    ];

    public function address()
    {
        return $this->belongsTo(Adress::class, 'adress_id');
    }
   public function getIsCurrentlyLiveAttribute(): bool
{
    $timezone = config('app.timezone') ?? 'Asia/Kolkata';
    $now = Carbon::now($timezone);

    $open = Carbon::createFromFormat('H:i:s', $this->open_time, $timezone)
        ->setDate($now->year, $now->month, $now->day);

    $close = Carbon::createFromFormat('H:i:s', $this->close_time, $timezone)
        ->setDate($now->year, $now->month, $now->day);

    // If close time <= open time, it means business closes after midnight (overnight)
    if ($close->lessThanOrEqualTo($open)) {
        // Close is next day, so add a day to close time
        $close->addDay();

        // If current time is before open time, it means we're in the early morning of close day, 
        // so shift open to previous day
        if ($now->lessThan($open)) {
            $open->subDay();
        }
    }

    return $now->between($open, $close);
}

}
