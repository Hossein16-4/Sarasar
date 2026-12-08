<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SupportMessenger
{
    public const EMAIL = 'support@sarasar.local';

    public function send(User $recipient, string $body): Message
    {
        $supportUser = User::firstOrCreate(
            ['email' => self::EMAIL],
            [
                'name' => 'پشتیبانی سراسر',
                'role' => 'admin',
                'password' => Hash::make(Str::random(64)),
            ],
        );

        if ($supportUser->is($recipient) || ! $supportUser->isAdmin()) {
            throw ValidationException::withMessages([
                'support_message' => 'ارسال پیام از حساب پشتیبانی امکان‌پذیر نیست.',
            ]);
        }

        $conversation = Conversation::betweenUsers($supportUser, $recipient);
        $message = $conversation->messages()->create([
            'sender_id' => $supportUser->id,
            'body' => $body,
        ]);
        $conversation->touch();

        return $message;
    }
}
