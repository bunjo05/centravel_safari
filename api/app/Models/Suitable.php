<?php

namespace App\Models;

use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Suitable extends Model
{
    use HasFactory;
    use Sluggable;

    protected $fillable = [
        'suitableName'
    ];
    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'suitableName'
            ]
        ];
    }

    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }

}
