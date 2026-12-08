<?php

use App\Models\Conversation;
use App\Models\Post;
use App\Models\User;
use App\Services\SupportMessenger;

it('blocks banned users from new interactions but lets them answer an existing conversation', function () {
    $bannedUser = User::factory()->create([
        'role' => 'customer',
        'banned_at' => now(),
    ]);
    $otherUser = User::factory()->create(['role' => 'hotel']);
    $post = Post::create(['user_id' => $otherUser->id, 'body' => 'Post for moderation test']);
    $conversation = Conversation::betweenUsers($bannedUser, $otherUser);

    $this->actingAs($bannedUser)
        ->post(route('posts.store'), ['body' => 'A new post'])
        ->assertForbidden();

    $this->postJson(route('posts.comments.store', $post), ['body' => 'A new comment'])
        ->assertForbidden();

    $this->post(route('messages.start', $otherUser))
        ->assertForbidden();

    $this->postJson(route('messages.messages.store', $conversation), ['body' => 'Reply in existing chat'])
        ->assertOk();

    $this->assertDatabaseHas('messages', [
        'conversation_id' => $conversation->id,
        'sender_id' => $bannedUser->id,
        'body' => 'Reply in existing chat',
    ]);
});

it('allows an admin to ban and unban a user and optionally notify them', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'customer']);

    $this->actingAs($admin)
        ->patch(route('admin.users.ban', $user), [
            'send_support_message' => '1',
            'support_message' => 'حساب شما موقتاً مسدود شد.',
        ])
        ->assertSessionHas('success');

    expect($user->refresh()->isBanned())->toBeTrue();

    $supportUser = User::query()->where('email', SupportMessenger::EMAIL)->firstOrFail();
    $conversation = Conversation::betweenUsers($supportUser, $user);

    $this->assertDatabaseHas('messages', [
        'conversation_id' => $conversation->id,
        'sender_id' => $supportUser->id,
        'body' => 'حساب شما موقتاً مسدود شد.',
    ]);

    $this->patch(route('admin.users.ban', $user))
        ->assertSessionHas('success');

    expect($user->refresh()->isBanned())->toBeFalse();
});

it('deletes an admin-selected post and optionally messages its owner', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create(['role' => 'hotel']);
    $post = Post::create(['user_id' => $owner->id, 'body' => 'Post to delete']);

    $this->actingAs($admin)
        ->delete(route('admin.posts.destroy', $post), [
            'send_support_message' => '1',
            'support_message' => 'پست شما حذف شد.',
        ])
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('posts', ['id' => $post->id]);

    $supportUser = User::query()->where('email', SupportMessenger::EMAIL)->firstOrFail();
    $conversation = Conversation::betweenUsers($supportUser, $owner);

    $this->assertDatabaseHas('messages', [
        'conversation_id' => $conversation->id,
        'sender_id' => $supportUser->id,
        'body' => 'پست شما حذف شد.',
    ]);
});

it('allows an admin to delete a non-admin account', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $user = User::factory()->create(['role' => 'customer']);

    $this->actingAs($admin)
        ->delete(route('admin.users.destroy', $user))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});
