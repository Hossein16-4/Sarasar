<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Conversation extends Model
{
    protected $fillable = [
        'user_one_id',
        'user_two_id',
    ];

    public function userOne(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_one_id');
    }

    public function userTwo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_two_id');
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
        return $user->id === $this->user_one_id ? $this->userTwo : $this->userOne;
    }

    /**
     * Count of unread messages in this conversation, from the given user's perspective.
     *
     * Runs one query. Fine for a single conversation (e.g. the chat header),
     * but for a list of many conversations prefer withCount() in the query
     * that fetches them, to avoid an N+1 query per conversation.
     */
    public function unreadCountFor(User $user): int
    {
        return $this->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->count();
    }

    /**
     * Find or create a conversation with participants stored in stable ID order.
     */
    public static function betweenUsers(User $userOne, User $userTwo): self
    {
        if ($userOne->id > $userTwo->id) {
            [$userOne, $userTwo] = [$userTwo, $userOne];
        }

        return static::firstOrCreate([
            'user_one_id' => $userOne->id,
            'user_two_id' => $userTwo->id,
        ]);
    }
}
