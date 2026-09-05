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
            $unreadCount = $conversation->unread_count;
            $isUnread = $unreadCount > 0;
            @endphp
            <a
                href="{{ route('messages.show', $conversation) }}"
                data-conversation-id="{{ $conversation->id }}"
                data-unread-row
                class="flex items-center gap-3 border-r-4 px-4 py-3 transition-colors hover:bg-gray-50 {{ $isUnread ? 'border-cyan-500 bg-cyan-50/60' : 'border-transparent' }}">
                <div class="relative flex-shrink-0">
                    <img
                        src="{{ $other->avatar ? asset('storage/' . $other->avatar) : asset('images/default-avatar.png') }}"
                        alt="{{ $other->name }}"
                        class="h-12 w-12 rounded-full object-cover">

                    <span
                        data-unread-count="{{ $unreadCount }}"
                        aria-label="{{ $unreadCount }} پیام خوانده‌نشده"
                        class="absolute -right-1 -top-1 {{ $isUnread ? 'flex' : 'hidden' }} h-5 min-w-5 items-center justify-center rounded-full border-2 border-white bg-gradient-to-br from-cyan-500 to-sky-500 px-1 text-[10px] font-bold leading-none text-white shadow-sm">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex items-center justify-between gap-2">
                        <p class="truncate font-semibold text-gray-900">{{ $other->name }}</p>
                        @if($lastMessage?->created_at)
                        <span class="flex-shrink-0 text-xs text-gray-400">{{ $lastMessage->created_at->diffForHumans() }}</span>
                        @endif
                    </div>
                    <p data-unread-preview class="truncate text-sm {{ $isUnread ? 'font-semibold text-gray-900' : 'text-gray-500' }}">
                        {{ $lastMessage?->body ?? 'گفتگو را شروع کنید' }}
                    </p>
                </div>
            </a>
            @endforeach
        </div>
        @endif
    </div>

    <script>
        window.addEventListener('messages:unread-updated', event => {
            const conversations = event.detail?.conversations || {};

            document.querySelectorAll('[data-unread-row]').forEach(row => {
                const count = Number(conversations[row.dataset.conversationId] || 0);
                const badge = row.querySelector('[data-unread-count]');
                const preview = row.querySelector('[data-unread-preview]');
                const isUnread = count > 0;

                row.classList.toggle('border-cyan-500', isUnread);
                row.classList.toggle('bg-cyan-50/60', isUnread);
                row.classList.toggle('border-transparent', !isUnread);

                badge?.classList.toggle('hidden', !isUnread);
                badge?.classList.toggle('flex', isUnread);

                if (badge) {
                    badge.dataset.unreadCount = count;
                    badge.textContent = count > 99 ? '99+' : count;
                }

                preview?.classList.toggle('font-semibold', isUnread);
                preview?.classList.toggle('text-gray-900', isUnread);
                preview?.classList.toggle('text-gray-500', !isUnread);
            });
        });
    </script>
</x-layout>