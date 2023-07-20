<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;
    protected $fillable = [
    'tripName',
    'location', 
    'rating',
    'site', 
    'minAge',
    'minDays',
    'maxAge', 
    'minPrice',
    'couplePrice',
    'soloPrice', 
    'species', 
    'tripAdvise', 
    'tripIncludes' => 'array', 
    'tripExcludes'=> 'array', 
    'itinerary', 
    'tripOverview', 
    'description' ,
    'tripImage', 
    'shortDescription',
    'trending'];

    // Relationship to User
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
