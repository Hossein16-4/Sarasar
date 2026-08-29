<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post): JsonResponse
    {
        $validated = $request->validate([
            'body' => 'required|string|max:1000',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ]);

        $parent = null;

        if (! empty($validated['parent_id'])) {
            $parent = Comment::findOrFail($validated['parent_id']);

            if ($parent->post_id !== $post->id) {
                abort(422, 'کامنت والد متعلق به این پست نیست.');
            }

            if ($parent->parent_id !== null) {
                abort(422, 'فقط تا یک سطح ریپلای مجاز است.');
            }
        }

        $comment = $post->comments()->create([
            'user_id' => $request->user()->id,
            'parent_id' => $parent?->id,
            'body' => $validated['body'],
        ]);

        $comment->load('user');

        if ($parent) {
            $html = view('components.reply-item', ['reply' => $comment])->render();
        } else {
            $comment->setRelation('replies', collect());
            $html = view('components.comment-item', ['comment' => $comment])->render();
        }

        return response()->json([
            'html' => $html,
            'parentId' => $comment->parent_id,
            'count' => $post->comments()->count(),
        ]);
    }

    public function update(Request $request, Post $post, Comment $comment): JsonResponse
    {
        $this->authorizeComment($request, $post, $comment);

        $validated = $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        $comment->update(['body' => $validated['body']]);

        return response()->json([
            'body' => $comment->body,
        ]);
    }

    public function destroy(Request $request, Post $post, Comment $comment): JsonResponse
    {
        $this->authorizeComment($request, $post, $comment);

        $comment->delete();

        return response()->json([
            'count' => $post->comments()->count(),
        ]);
    }

    private function authorizeComment(Request $request, Post $post, Comment $comment): void
    {
        if ($comment->post_id !== $post->id || $comment->user_id !== $request->user()->id) {
            abort(403);
        }
    }
}
