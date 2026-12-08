<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostMedia;
use App\Models\PostView;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'body' => 'nullable|required_without:media|string|max:2200',
            'media' => 'nullable|required_without:body|array|max:10',
            'media.*' => 'file|mimes:jpg,jpeg,png,gif,mp4,mov,avi|max:20480',
        ]);

        $post = DB::transaction(function () use ($validated, $request) {
            $post = Post::create([
                'user_id' => $request->user()->id,
                'body' => $validated['body'] ?? null,
            ]);

            foreach ($request->file('media', []) as $index => $file) {
                $path = $file->store('posts', 'public');

                $type = str_starts_with($file->getMimeType(), 'video/')
                    ? 'video'
                    : 'image';

                PostMedia::create([
                    'post_id' => $post->id,
                    'type' => $type,
                    'path' => $path,
                    'order' => $index,
                ]);
            }

            return $post;
        });

        return redirect()->route('posts.show', $post)->with('success', 'پست با موفقیت منتشر شد.');
    }

    public function edit(Request $request, Post $post): View
    {
        abort_unless($request->user()->id === $post->user_id, 403);

        return view('posts.edit', ['post' => $post]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        abort_unless($request->user()->id === $post->user_id, 403);

        $validated = $request->validate([
            'body' => 'nullable|string|max:2200',
        ]);

        $post->update(['body' => $validated['body'] ?? null]);

        return redirect()->route('posts.show', $post)->with('success', 'پست با موفقیت ویرایش شد.');
    }

    public function destroy(Request $request, Post $post): RedirectResponse
    {
        abort_unless($request->user()->id === $post->user_id, 403);

        $post->load(['media', 'user']);
        $mediaPaths = $post->media->pluck('path');
        $username = $post->user->username;
        $post->delete();

        foreach ($mediaPaths as $path) {
            Storage::disk('public')->delete($path);
        }

        $redirect = $username
            ? redirect()->route('profiles.show', ['user' => $username])
            : redirect()->route('profiles.show.id', $post->user);

        return $redirect->with('success', 'پست با موفقیت حذف شد.');
    }

    public function show(Post $post, Request $request)
    {
        PostView::query()->insertOrIgnore([
            'post_id' => $post->id,
            'user_id' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $post->load(['user' => function ($query) use ($request) {
            $query->with('hotel')->withExists(['followers as followed_by_me' => fn ($q) => $q->where('follower_id', $request->user()->id)]);
        }, 'media'])
            ->loadCount(['likes', 'comments', 'views'])
            ->loadExists(['likes as liked_by_me' => fn ($q) => $q->where('user_id', $request->user()->id)]);

        $comments = $post->rootComments()->with(['user', 'replies.user'])->get();

        $openComments = $request->query('comments') === 'open';

        return view('posts.show', [
            'post' => $post,
            'comments' => $comments,
            'openComments' => $openComments,
        ]);
    }
}
