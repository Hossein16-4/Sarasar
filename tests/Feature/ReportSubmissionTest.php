<?php

use App\Models\Post;
use App\Models\User;

it('allows a user to report another user with a required reason', function () {
    $reporter = User::factory()->create(['role' => 'customer']);
    $reportedUser = User::factory()->create(['role' => 'hotel']);

    $this->actingAs($reporter)
        ->from(route('profiles.show.id', $reportedUser))
        ->post(route('reports.store'), [
            'reportable_type' => 'user',
            'reportable_id' => $reportedUser->id,
            'reason_category' => 'harassment',
            'reason' => 'این کاربر رفتار آزاردهنده دارد.',
        ])
        ->assertRedirect(route('profiles.show.id', $reportedUser))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('reports', [
        'reporter_id' => $reporter->id,
        'reportable_type' => User::class,
        'reportable_id' => $reportedUser->id,
        'reason_category' => 'harassment',
        'status' => 'pending',
    ]);
});

it('allows a user to report a post but prevents reporting their own content', function () {
    $reporter = User::factory()->create(['role' => 'customer']);
    $postOwner = User::factory()->create(['role' => 'hotel']);
    $post = Post::create(['user_id' => $postOwner->id, 'body' => 'Reported post']);

    $this->actingAs($reporter)
        ->post(route('reports.store'), [
            'reportable_type' => 'post',
            'reportable_id' => $post->id,
            'reason' => 'این پست مشکل دارد.',
        ])
        ->assertSessionHas('success');

    $this->assertDatabaseHas('reports', [
        'reporter_id' => $reporter->id,
        'reportable_type' => Post::class,
        'reportable_id' => $post->id,
    ]);

    $this->actingAs($postOwner)
        ->postJson(route('reports.store'), [
            'reportable_type' => 'post',
            'reportable_id' => $post->id,
            'reason' => 'گزارش خودم',
        ])
        ->assertUnprocessable();
});
