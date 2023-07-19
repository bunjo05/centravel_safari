<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'country',
        'phone',
        'email',
        'date',
        'time',
        'travellerNumber',
        'children',
        'bookingStatus',
        'minPrice'
        // 'totalChildrenPrice',
        // 'totalAmount',
        // 'grandTotalAmount'
    ];

    public function trip() {
        return $this->belongsTo(Trip::class, 'trip_id');
    }

}
