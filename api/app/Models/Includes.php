<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Includes extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'includesName'
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'includesName'
            ]
        ];
    }
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
