<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripType extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'typeName'
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'typeName'
            ]
        ];
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }   

}
