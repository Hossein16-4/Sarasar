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
