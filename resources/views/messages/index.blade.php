<!-- Order your soul. Reduce your wants. - Augustine -->
<x-layout title="پیام‌ها">
    <div class="mx-auto mb-24 mt-4 w-full max-w-2xl px-4">
        <h1 class="mb-4 text-xl font-bold text-gray-900">پیام‌ها</h1>

        @if($conversations->isEmpty())
        <p class="mt-10 text-center text-gray-500">هنوز گفتگویی نداری.</p>
        @else
        <div class="divide-y divide-gray-100 overflow-hidden rounded-2xl border border-gray-100 bg-white">
            @foreach($conversations as $conversation)
            @php
            $other = $conversation->otherParticipant(auth()->user());
            $lastMessage = $conversation->lastMessage;
            $conversationHref = $conversation->exists ? route('messages.show', $conversation) : '#';
            $unreadCount = $conversation->messages
            ->filter(fn ($message) => $message->sender_id !== auth()->id() && $message->read_at === null)
            ->count();
            $isUnread = $unreadCount > 0;
            @endphp
            <a href="{{ $conversationHref }}" class="flex items-center gap-3 px-4 py-3 transition-colors hover:bg-gray-50">
                <div class="relative flex-shrink-0">
                    <img
                        src="{{ $other->avatar ? asset('storage/' . $other->avatar) : asset('images/default-avatar.png') }}"
                        alt="{{ $other->name }}"
                        class="h-12 w-12 rounded-full object-cover">

                    @if($isUnread)
                    <span
                        data-unread-count="{{ $unreadCount }}"
                        aria-label="{{ $unreadCount }} پیام خوانده‌نشده"
                        class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full border-2 border-white bg-gradient-to-br from-cyan-500 to-sky-500 px-1 text-[10px] font-bold leading-none text-white shadow-sm">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                    @endif
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <p class="truncate font-semibold text-gray-900">{{ $other->name }}</p>
                        @if($lastMessage?->created_at)
                        <span class="flex-shrink-0 text-xs text-gray-400">{{ $lastMessage->created_at->diffForHumans() }}</span>
                        @endif
                    </div>
                    <p class="truncate text-sm {{ $isUnread ? 'font-semibold text-gray-900' : 'text-gray-500' }}">
                        {{ $lastMessage?->body ?? 'گفتگو را شروع کنید' }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>
</x-layout>