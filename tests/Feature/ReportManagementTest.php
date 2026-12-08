<?php

use App\Models\Conversation;
use App\Models\Post;
use App\Models\Report;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

it('updates a user report and sends the editable message from support', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $reporter = User::factory()->create(['role' => 'customer']);
    $reportedUser = User::factory()->create(['role' => 'customer']);
    $report = Report::create([
        'reporter_id' => $reporter->id,
        'reportable_type' => User::class,
        'reportable_id' => $reportedUser->id,
        'reason' => 'این حساب محتوای نامناسب منتشر کرده است.',
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.reports.update', $report), [
            'status' => 'resolved',
            'admin_note' => 'بررسی شد.',
            'send_support_message' => '1',
            'support_message' => 'پیام ویرایش‌شده از پشتیبانی',
        ])
        ->assertRedirect();

    $report->refresh();
    expect($report->status)->toBe('resolved')
        ->and($report->admin_note)->toBe('بررسی شد.')
        ->and($report->reviewed_by)->toBe($admin->id)
        ->and($report->reviewed_at)->not->toBeNull();

    $this->assertSupportMessageSentTo($reportedUser, 'پیام ویرایش‌شده از پشتیبانی');
});

it('sends a post report message to the post owner', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $reporter = User::factory()->create(['role' => 'customer']);
    $postOwner = User::factory()->create(['role' => 'hotel']);
    $post = Post::create([
        'user_id' => $postOwner->id,
        'body' => 'پست گزارش‌شده',
    ]);
    $report = Report::create([
        'reporter_id' => $reporter->id,
        'reportable_type' => Post::class,
        'reportable_id' => $post->id,
        'reason' => 'این پست شامل تخلف است.',
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.reports.update', $report), [
            'status' => 'reviewed',
            'send_support_message' => '1',
            'support_message' => 'لطفاً پست خود را بازبینی کنید.',
        ])
        ->assertRedirect();

    $this->assertSupportMessageSentTo($postOwner, 'لطفاً پست خود را بازبینی کنید.');
});

function assertSupportMessageSentTo(User $recipient, string $body): void
{
    $supportUser = User::query()->where('email', 'support@sarasar.local')->firstOrFail();
    $firstParticipantId = min($supportUser->id, $recipient->id);
    $secondParticipantId = max($supportUser->id, $recipient->id);
    $conversation = Conversation::query()
        ->where('user_one_id', $firstParticipantId)
        ->where('user_two_id', $secondParticipantId)
        ->firstOrFail();

    $message = $conversation->messages()->firstOrFail();

    expect($message->sender_id)->toBe($supportUser->id)
        ->and($message->body)->toBe($body)
        ->and($message->read_at)->toBeNull();
}
