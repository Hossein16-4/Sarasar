<!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
<x-layout :title="$otherParticipant->name">
    <div
        class="mx-auto flex h-[calc(100vh-160px)] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white md:mt-4"
        x-data="{
            lastId: {{ $conversation->messages->last()?->id ?? 0 }},
            body: '',
            sending: false,

            send() {
                const body = this.body.trim();
                if (this.sending || !body) return;
                this.sending = true;

                fetch('{{ route('messages.messages.store', $conversation) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ body }),
                })
                    .then(response => response.json())
                    .then(data => {
                        this.$refs.list.insertAdjacentHTML('beforeend', data.html);
                        this.lastId = data.id;
                        this.body = '';
                        this.scrollToBottom();
                    })
                    .finally(() => {
                        this.sending = false;
                    });
            },

            poll() {
                fetch('{{ route('messages.messages.poll', $conversation) }}?after_id=' + this.lastId, {
                    headers: { 'Accept': 'application/json' },
                })
                    .then(response => response.json())
                    .then(data => {
                        // Update DOM for messages that were just marked as read
                        if (data.readMessageIds && data.readMessageIds.length > 0) {
                            data.readMessageIds.forEach(msgId => {
                                const msgElement = document.getElementById('message-' + msgId);
                                if (msgElement) {
                                    const checkIcons = msgElement.querySelectorAll('.fas.fa-check');
                                    if (checkIcons.length === 1) {
                                        // Single tick: add second tick
                                        const newTick = checkIcons[0].cloneNode(true);
                                        newTick.setAttribute('title', 'خوانده شد');
                                        checkIcons[0].parentElement.appendChild(newTick);
                                    }
                                }
                            });
                        }
                        
                        // Add new messages
                        if (data.html) {
                            this.$refs.list.insertAdjacentHTML('beforeend', data.html);
                            this.scrollToBottom();
                        }
                        this.lastId = data.lastId;
                    });
            },

            scrollToBottom() {
                this.$nextTick(() => {
                    this.$refs.list.scrollTop = this.$refs.list.scrollHeight;
                });
            },
        }"
        x-init="scrollToBottom(); setInterval(() => poll(), 1000);">
        <div class="flex items-center gap-3 border-b border-gray-100 px-4 py-3">
            <div class="md:hidden">
                <x-back-button :href="route('messages.index')" label="بازگشت به لیست پیام‌ها" />
            </div>
            <img
                src="{{ $otherParticipant->avatar ? asset('storage/' . $otherParticipant->avatar) : asset('images/default-avatar.png') }}"
                alt="{{ $otherParticipant->name }}"
                class="h-10 w-10 flex-shrink-0 rounded-full object-cover">
            <p class="font-semibold text-gray-900">{{ $otherParticipant->name }}</p>
        </div>

        <div x-ref="list" class="flex-1 overflow-y-auto px-4 py-4">
            @forelse($conversation->messages as $message)
            <x-message-bubble :message="$message" :auth-user-id="auth()->id()" />
            @empty
            <p class="mt-10 text-center text-sm text-gray-400">اولین پیام رو بفرست و گفتگو رو شروع کن.</p>
            @endforelse
        </div>

        <form @submit.prevent="send()" class="flex items-center gap-2 border-t border-gray-100 px-4 py-3">
            <input
                x-model="body"
                type="text"
                maxlength="2000"
                placeholder="پیامت رو بنویس..."
                class="flex-1 rounded-full border border-gray-200 px-4 py-2 text-sm focus:border-cyan-400 focus:outline-none">
            <button
                type="submit"
                :disabled="sending"
                class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-cyan-600 text-white disabled:opacity-50">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>
</x-layout>