<?php

use App\Models\User;
use Illuminate\Support\Facades\Storage;

it('allows the user to remove the profile avatar', function () {
    Storage::fake('public');
    Storage::disk('public')->put('avatars/old-avatar.jpg', 'fake-image-content');

    $user = User::factory()->create([
        'name' => 'علی',
        'role' => 'customer',
        'avatar' => 'avatars/old-avatar.jpg',
    ]);

    $this->actingAs($user)
        ->from(route('settings.profile.edit'))
        ->put(route('settings.profile.update'), [
            'name' => 'علی جدید',
            'remove_avatar' => '1',
        ])
        ->assertRedirect(route('settings.profile.edit'));

    $user->refresh();

    expect($user->avatar)->toBeNull()
        ->and(Storage::disk('public')->exists('avatars/old-avatar.jpg'))->toBeFalse();
});

it('allows the user to change their username', function () {
    $user = User::factory()->create([
        'role' => 'customer',
        'username' => 'old_username',
    ]);

    $this->actingAs($user)
        ->put(route('settings.profile.update'), [
            'name' => $user->name,
            'username' => 'new_username',
        ])
        ->assertRedirect(route('settings.profile.edit'));

    expect($user->refresh()->username)->toBe('new_username');
});

it('rejects a username that belongs to another user', function () {
    User::factory()->create(['username' => 'taken_username']);
    $user = User::factory()->create([
        'role' => 'customer',
        'username' => 'my_username',
    ]);

    $this->actingAs($user)
        ->from(route('settings.profile.edit'))
        ->put(route('settings.profile.update'), [
            'name' => $user->name,
            'username' => 'taken_username',
        ])
        ->assertRedirect(route('settings.profile.edit'))
        ->assertSessionHasErrors('username');

    expect($user->refresh()->username)->toBe('my_username');
});

it('allows a hotel to change its username', function () {
    $user = User::factory()->create([
        'role' => 'hotel',
        'username' => 'old_hotel_name',
    ]);
    $user->hotel()->create(['city' => 'Tehran']);

    $this->actingAs($user)
        ->put(route('settings.profile.update'), [
            'name' => $user->name,
            'username' => 'new_hotel_name',
            'city' => 'Tehran',
        ])
        ->assertRedirect(route('settings.profile.edit'));

    expect($user->refresh()->username)->toBe('new_hotel_name');
});
