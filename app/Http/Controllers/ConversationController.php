<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConversationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = $user->conversations()
            ->with(['customer', 'hotel', 'lastMessage'])
            ->withCount(['messages as unread_count' => fn ($query) => $query
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')])
            ->get()
            ->sortByDesc(fn (Conversation $conversation) => $conversation->lastMessage?->created_at ?? $conversation->created_at)
            ->values();

        return view('messages.index', compact('conversations'));
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorizeParticipant($conversation, $request->user());

        $conversation->load(['customer', 'hotel', 'messages.sender']);

        // Mark messages sent by the other participant as read.
        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('messages.show', [
            'conversation' => $conversation,
            'otherParticipant' => $conversation->otherParticipant($request->user()),
        ]);
    }

    /**
     * Start a new conversation with a user, or jump to the existing one.
     */
    public function store(Request $request, User $user): RedirectResponse
    {
        $authUser = $request->user();

        if ($authUser->id === $user->id) {
            abort(422, 'نمی‌توانید با خودتان گفتگو شروع کنید.');
        }

        if ($authUser->isCustomer() && $user->isHotel()) {
            $conversation = Conversation::betweenCustomerAndHotel($authUser, $user);
        } elseif ($authUser->isHotel() && $user->isCustomer()) {
            $conversation = Conversation::betweenCustomerAndHotel($user, $authUser);
        } else {
            abort(422, 'گفتگو فقط بین مشتری و هتل امکان‌پذیر است.');
        }

        return redirect()->route('messages.show', $conversation);
    }

    private function authorizeParticipant(Conversation $conversation, User $user): void
    {
        if ($conversation->customer_id !== $user->id && $conversation->hotel_id !== $user->id) {
            abort(403);
        }
    }
}
