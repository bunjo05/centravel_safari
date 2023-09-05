<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Excludes extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'excludesName'
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'excludesName'
            ]
            ];
    }
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
