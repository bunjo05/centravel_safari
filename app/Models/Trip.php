<?php

namespace App\Models;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Trip extends Model
{
    use HasFactory;   
    use Sluggable;

    protected $fillable = [
    'tripName',
    'location', 
    'region',
    'site', 
    'suitable',
    'type',
    'minAge',
    'minDays',
    'maxAge', 
    'minPrice',
    'couplePrice',
    'soloPrice', 
    'species', 
    'tripAdvise', 
    'tripIncludes', 
    'tripExcludes', 
    'itinerary', 
    'tripOverview', 
    'description' ,
    'tripImage', 
    'tripImage2',
    'tripImage3',
    'shortDescription',
    'trending'];

    public function setSuitableAttribut($value)

    {
        $this->attributes['suitable'] = json_encode($value);
    }


    public function scopeFilter($query, array $fitlers) {
        if($fitlers['includes'] ?? false) {
            $query->where('tripIncludes', 'like', '%' . request('includes') . '%');
        }
    }

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'tripName'
            ]
        ];
    }

    // Relationship to User
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function images() {
        return $this->hasMany(Image::class);
    }

    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}
