<?php

use App\Models\User;

it('allows :role users to publish posts', function (string $role) {
    $user = User::factory()->create(['role' => $role]);

    $this->actingAs($user)
        ->post(route('posts.store'), ['body' => "Post by {$role}"])
        ->assertSessionHas('success');

    $this->assertDatabaseHas('posts', [
        'user_id' => $user->id,
        'body' => "Post by {$role}",
    ]);
})->with(['customer', 'hotel', 'admin']);
