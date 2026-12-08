<?php

use App\Models\User;
use Illuminate\Support\Facades\Blade;

it('renders the follow button across customer and hotel roles', function (string $followerRole, string $followedRole) {
    $follower = User::factory()->make(['role' => $followerRole]);
    $follower->id = 101;
    $followed = User::factory()->make(['role' => $followedRole]);
    $followed->id = 202;
    $followed->setAttribute('followed_by_me', false);

    $this->actingAs($follower);

    $html = Blade::render('<x-follow-button :user="$user" />', ['user' => $followed]);

    expect($html)
        ->toContain(route('users.follow.toggle', $followed))
        ->toContain('دنبال کردن');
})->with([
    'customer follows customer control' => ['customer', 'customer'],
    'customer follows hotel control' => ['customer', 'hotel'],
    'hotel follows customer control' => ['hotel', 'customer'],
    'hotel follows hotel control' => ['hotel', 'hotel'],
]);

it('allows :followerRole users to follow :followedRole users', function (string $followerRole, string $followedRole) {
    $follower = User::factory()->create(['role' => $followerRole]);
    $followed = User::factory()->create(['role' => $followedRole]);

    $this->actingAs($follower)
        ->postJson(route('users.follow.toggle', $followed))
        ->assertOk()
        ->assertExactJson(['following' => true]);

    $this->assertDatabaseHas('follows', [
        'follower_id' => $follower->id,
        'following_id' => $followed->id,
    ]);

    $this->postJson(route('users.follow.toggle', $followed))
        ->assertOk()
        ->assertExactJson(['following' => false]);

    $this->assertDatabaseMissing('follows', [
        'follower_id' => $follower->id,
        'following_id' => $followed->id,
    ]);
})->with([
    'customer follows customer' => ['customer', 'customer'],
    'customer follows hotel' => ['customer', 'hotel'],
    'hotel follows customer' => ['hotel', 'customer'],
    'hotel follows hotel' => ['hotel', 'hotel'],
]);

it('prevents a user from following themselves', function () {
    $user = User::factory()->create(['role' => 'customer']);

    $this->actingAs($user)
        ->postJson(route('users.follow.toggle', $user))
        ->assertUnprocessable();
});
