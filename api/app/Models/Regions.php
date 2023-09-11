<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Regions extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'regionName'
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'regionName'
            ]
            ];
    }
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
