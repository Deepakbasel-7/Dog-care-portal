<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Listing extends Model
{
    use HasFactory;

    // Update the table name to match the new purpose
    protected $table = 'dog_hostels';

    protected $fillable = [
        'hostel_name',
        'description',
        'contact',
        'image',
        'price',
        'location',
        'latitude',
        'longitude',
        'user_id',
        'status',
        'capacity',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'hostel_id');
    }
}
