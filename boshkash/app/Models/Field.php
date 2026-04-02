<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'name',
        'description',
        'location',
        'price_per_hour',
        'image_url',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
