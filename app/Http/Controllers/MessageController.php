<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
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

        $messages = $conversation->messages()
            ->with('sender')
            ->where('id', '>', $validated['after_id'] ?? 0)
            ->oldest()
            ->get();

        $html = $messages->map(fn($message) => view('components.message-bubble', [
            'message' => $message,
            'authUserId' => $request->user()->id,
        ])->render())->implode('');

        return response()->json([
            'html' => $html,
            'lastId' => $messages->last()?->id ?? $validated['after_id'] ?? 0,
            'readMessageIds' => $unreadMessages->toArray(),
        ]);
    }

    private function authorizeParticipant(Conversation $conversation, User $user): void
    {
        if ($conversation->customer_id !== $user->id && $conversation->hotel_id !== $user->id) {
            abort(403);
        }
    }
}
