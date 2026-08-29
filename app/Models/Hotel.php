<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'user_id',
        'username',
        'city',
        'address',
        'star_rating',
        'bio',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
