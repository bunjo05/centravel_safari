<?php

namespace App\Models;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        // 'trip_id',
        'name',
        'country',
        'phone',
        'email',
        'date',
        'time',
        'travellerNumber',
        'children',
        'bookingStatus',
        'paymentMode'        
    ];
    public function trip() {
        return $this->belongsTo(Trip::class, 'trips_id');
    }
}
