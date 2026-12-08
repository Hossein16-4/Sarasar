<?php

use App\Models\User;
use Illuminate\Support\Facades\Blade;

it('shows a customer profile and their posts through the shared profile action', function () {
    $this->withoutVite();

    $user = User::factory()->create([
        'name' => 'Customer Profile',
        'role' => 'customer',
        'username' => null,
        'bio' => 'Customer bio',
    ]);
    $user->posts()->create(['body' => 'Customer profile post']);

    $this->actingAs($user)
        ->get(route('profiles.show.id', $user))
        ->assertOk()
        ->assertSee('Customer Profile')
        ->assertSee('Customer bio')
        ->assertSee('Customer profile post');
});

it('links the current customer carousel item to their shared profile page', function () {
    $user = User::factory()->make([
        'name' => 'Customer Profile',
        'role' => 'customer',
        'username' => null,
    ]);
    $user->id = 501;

    $html = Blade::render(
        '<x-following-carousel :items="$items" :user="$user" />',
        ['items' => collect(), 'user' => $user],
    );

    expect($html)
        ->toContain(route('profiles.show.id', $user))
        ->not->toContain(route('settings.profile.edit'));
});
