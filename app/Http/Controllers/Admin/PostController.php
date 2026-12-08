<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Services\SupportMessenger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->isAdmin(), 403);

        $posts = Post::with('user')->withCount(['likes', 'comments'])->latest()->paginate(20);

        return view('admin.posts.index', ['posts' => $posts]);
    }

    public function destroy(Request $request, Post $post, SupportMessenger $supportMessenger): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'send_support_message' => ['nullable', 'boolean'],
            'support_message' => ['required_if:send_support_message,1', 'nullable', 'string', 'max:2000'],
        ]);

        $shouldSendMessage = (bool) ($validated['send_support_message'] ?? false);
        $post->load(['media', 'user']);

        if ($shouldSendMessage && $post->user->email === SupportMessenger::EMAIL) {
            throw ValidationException::withMessages([
                'support_message' => 'ارسال پیام به حساب پشتیبانی ممکن نیست.',
            ]);
        }

        $mediaPaths = $post->media->pluck('path');

        DB::transaction(function () use ($post, $supportMessenger, $shouldSendMessage, $validated): void {
            if ($shouldSendMessage) {
                $supportMessenger->send($post->user, $validated['support_message']);
            }

            $post->delete();
        });

        foreach ($mediaPaths as $path) {
            Storage::disk('public')->delete($path);
        }

        $successMessage = 'پست حذف شد.';

        if ($shouldSendMessage) {
            $successMessage .= ' پیام پشتیبانی به صاحب پست ارسال شد.';
        }

        return back()->with('success', $successMessage);
    }
}
