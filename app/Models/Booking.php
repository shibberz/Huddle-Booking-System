<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_name',
        'booking_date',
        'time_slot',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}