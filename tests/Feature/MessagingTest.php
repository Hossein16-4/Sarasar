<?php

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;

test('sent messages align to the right and received messages to the left', function () {
    $now = Carbon::now();

    $mine = new Message([
        'id' => 1,
        'sender_id' => 10,
        'body' => 'سلام من پیام خودم را فرستادم',
    ]);
    $mine->created_at = $now;
    $mine->updated_at = $now;

    $theirs = new Message([
        'id' => 2,
        'sender_id' => 8,
        'body' => 'سلام، پاسخ می‌دهم',
    ]);
    $theirs->created_at = $now;
    $theirs->updated_at = $now;

    $myHtml = Blade::render('<x-message-bubble :message="$message" :authUserId="10" />', ['message' => $mine]);
    $theirHtml = Blade::render('<x-message-bubble :message="$message" :authUserId="10" />', ['message' => $theirs]);

    expect($myHtml)
        ->toContain('justify-end')
        ->not->toContain('justify-start');

    expect($theirHtml)
        ->toContain('justify-start')
        ->not->toContain('justify-end');
});

test('conversation list shows the unread badge count', function () {
    $customer = User::factory()->make(['id' => 1, 'role' => 'customer', 'name' => 'مشتری']);
    $hotel = User::factory()->make(['id' => 2, 'role' => 'hotel', 'name' => 'هتل']);
    $conversation = new Conversation([
        'customer_id' => $customer->id,
        'hotel_id' => $hotel->id,
    ]);
    $conversation->id = 99;
    $conversation->exists = true;
    $conversation->unread_count = 2;
    $conversation->setRelation('customer', $customer);
    $conversation->setRelation('hotel', $hotel);

    $lastMessage = new Message([
        'id' => 10,
        'conversation_id' => $conversation->id,
        'sender_id' => $hotel->id,
        'body' => 'دو پیام خوانده‌نشده دارم',
        'read_at' => null,
    ]);
    $lastMessage->created_at = now()->subMinutes(2);
    $lastMessage->updated_at = now()->subMinutes(2);
    $conversation->setRelation('lastMessage', $lastMessage);

    $conversation->setRelation('messages', collect([
        new Message(['id' => 8, 'conversation_id' => $conversation->id, 'sender_id' => $hotel->id, 'body' => 'پیام اول', 'read_at' => null, 'created_at' => now()->subMinutes(5), 'updated_at' => now()->subMinutes(5)]),
        new Message(['id' => 9, 'conversation_id' => $conversation->id, 'sender_id' => $hotel->id, 'body' => 'پیام دوم', 'read_at' => null, 'created_at' => now()->subMinutes(4), 'updated_at' => now()->subMinutes(4)]),
    ]));

    $this->actingAs($customer);

    $html = view('messages.index', ['conversations' => collect([$conversation])])->render();

    expect($html)
        ->toContain('data-unread-count="2"')
        ->toContain('2');
});

test('sent message shows single tick until read', function () {
    $sentMessage = new Message([
        'id' => 1,
        'sender_id' => 10,
        'body' => 'پیام فرستاده شده',
        'read_at' => null,
    ]);
    $sentMessage->created_at = now();
    $sentMessage->updated_at = now();

    $html = Blade::render('<x-message-bubble :message="$message" :authUserId="10" />', ['message' => $sentMessage]);

    expect($html)
        ->toContain('fa-check')
        ->not->toContain('fa-check-double')
        ->toContain('title="ارسال شد"');
});

test('sent message shows double tick when read', function () {
    $readMessage = new Message([
        'id' => 2,
        'sender_id' => 10,
        'body' => 'پیام خوانده شده',
    ]);
    $readMessage->created_at = now()->subMinutes(1);
    $readMessage->updated_at = now()->subMinutes(1);
    $readMessage->read_at = now();

    $html = Blade::render('<x-message-bubble :message="$message" :authUserId="10" />', ['message' => $readMessage]);

    expect($html)
        ->toContain('fa-check-double')
        ->toContain('title="خوانده شد"');
});

test('received messages do not show tick indicators', function () {
    $receivedMessage = new Message([
        'id' => 3,
        'sender_id' => 8,
        'body' => 'پیام دریافتی',
        'read_at' => null,
    ]);
    $receivedMessage->created_at = now();
    $receivedMessage->updated_at = now();

    $html = Blade::render('<x-message-bubble :message="$message" :authUserId="10" />', ['message' => $receivedMessage]);

    $checkCount = substr_count($html, 'fa-check');
    expect($checkCount)->toBe(0);
});
