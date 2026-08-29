<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = [
        'customer_id',
        'hotel_id',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'hotel_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->oldest();
    }

    public function lastMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /**
     * Get the participant on the other side of the conversation for the given user.
     */
    public function otherParticipant(User $user): User
    {
        return $user->id === $this->customer_id ? $this->hotel : $this->customer;
    }

    /**
     * Find the existing conversation between a customer and a hotel, or create one.
     */
    public static function betweenCustomerAndHotel(User $customer, User $hotel): self
    {
        return static::firstOrCreate([
            'customer_id' => $customer->id,
            'hotel_id' => $hotel->id,
        ]);
    }
}
