<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function hotel()
    {
        return $this->hasOne(Hotel::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function isHotel(): bool
    {
        return $this->role === 'hotel';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'hotel_id', 'follower_id')->withTimestamps();
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'hotel_id')->withTimestamps();
    }

    public function conversationsAsCustomer(): HasMany
    {
        return $this->hasMany(Conversation::class, 'customer_id');
    }

    public function conversationsAsHotel(): HasMany
    {
        return $this->hasMany(Conversation::class, 'hotel_id');
    }

    /**
     * All conversations this user takes part in, regardless of role.
     * Not a true Eloquent relation (the user can match either FK column),
     * so it returns a query builder instead.
     */
    public function conversations(): Builder
    {
        return Conversation::where('customer_id', $this->id)
            ->orWhere('hotel_id', $this->id);
    }

    public function unreadMessagesCount(): int
    {
        return Message::whereHas('conversation', fn (Builder $query) => $query
            ->where('customer_id', $this->id)
            ->orWhere('hotel_id', $this->id))
            ->where('sender_id', '!=', $this->id)
            ->whereNull('read_at')
            ->count();
    }
}
