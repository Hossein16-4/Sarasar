<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function unreadCount(Request $request): JsonResponse
    {
        $user = $request->user();
        $conversationCounts = $user->conversations()
            ->withCount(['messages as unread_count' => fn ($query) => $query
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')])
            ->pluck('unread_count', 'id');

        return response()->json([
            'count' => $conversationCounts->sum(),
            'conversations' => $conversationCounts,
        ]);
    }

    public function store(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeParticipant($conversation, $request->user());

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'body' => $validated['body'],
        ]);

        $message->setRelation('sender', $request->user());

        // Bump the conversation so it moves to the top of the inbox list.
        $conversation->touch();

        return response()->json([
            'html' => view('components.message-bubble', [
                'message' => $message,
                'authUserId' => $request->user()->id,
            ])->render(),
            'id' => $message->id,
        ]);
    }

    /**
     * Return messages newer than the given id, for polling from the client.
     */
    public function poll(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeParticipant($conversation, $request->user());

        $validated = $request->validate([
            'after_id' => 'nullable|integer',
        ]);

        // Find unread messages from the other participant
        $unreadMessages = $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->pluck('id');

        // Mark them as read
        if ($unreadMessages->isNotEmpty()) {
            $conversation->messages()
                ->whereIn('id', $unreadMessages)
                ->update(['read_at' => now()]);
        }

        $readMessageIds = $conversation->messages()
            ->where('sender_id', $request->user()->id)
            ->whereNotNull('read_at')
            ->pluck('id')
            ->all();

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $validated['after_id'] ?? 0)
            ->oldest()
            ->get();

        $html = $messages->map(fn ($message) => view('components.message-bubble', [
            'message' => $message,
            'authUserId' => $request->user()->id,
        ])->render())->implode('');

        return response()->json([
            'html' => $html,
            'lastId' => $messages->last()?->id ?? $validated['after_id'] ?? 0,
            'readMessageIds' => $readMessageIds,
        ]);
    }

    private function authorizeParticipant(Conversation $conversation, User $user): void
    {
        if ($conversation->user_one_id !== $user->id && $conversation->user_two_id !== $user->id) {
            abort(403);
        }
    }
}
