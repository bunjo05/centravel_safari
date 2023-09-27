<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Specie extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'animalImage',
        'animalName',
        'animalCategory',
        'animalSubCategory',
        'description'
    ];
    // Relationship to User
    public function user() {
        return $this->belongsTo(User::class, 'user_id');
    }
}
