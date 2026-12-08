<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $fillable = [
        'user_id',
        'city',
        'address',
        'star_rating',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
