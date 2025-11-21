<?php

namespace App\Models;
use App\Models\Listing;


use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'hostel_id',
        'user_id',
        'booking_date',
        'end_date',
        'booking_time',
        'payment',
        'status',
        'service_type',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'end_date' => 'date',
        'booking_time' => 'datetime:H:i:s',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function hostel()
    {
        return $this->belongsTo(Listing::class, 'hostel_id');
    }

}