<!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
<x-layout :title="$otherParticipant->name">
    <div
        class="mx-auto flex h-[calc(100vh-160px)] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white md:mt-4"
        data-store-url="{{ route('messages.messages.store', $conversation) }}"
        data-poll-url="{{ route('messages.messages.poll', $conversation) }}"
        data-last-id="{{ $conversation->messages->last()?->id ?? 0 }}"
        x-data="chatRoom"
        x-init="init()">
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

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('chatRoom', () => ({
                lastId: 0,
                body: '',
                sending: false,
                polling: false,
                pollTimer: null,

                init() {
                    this.lastId = Number(this.$root.dataset.lastId || 0);
                    this.scrollToBottom();
                    this.pollTimer = setInterval(() => this.poll(), 1000);
                },

                send() {
                    const body = this.body.trim();
                    if (this.sending || !body) return;

                    this.sending = true;

                    fetch(this.$root.dataset.storeUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                'Accept': 'application/json',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({
                                body
                            }),
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('ارسال پیام ناموفق بود.');
                            return response.json();
                        })
                        .then(data => {
                            this.appendMessages(data.html);
                            this.lastId = data.id;
                            this.body = '';
                            this.scrollToBottom();
                        })
                        .catch(error => console.error(error))
                        .finally(() => {
                            this.sending = false;
                        });
                },

                poll() {
                    if (this.polling) return;

                    this.polling = true;

                    fetch(`${this.$root.dataset.pollUrl}?after_id=${this.lastId}`, {
                            headers: {
                                'Accept': 'application/json'
                            },
                        })
                        .then(response => {
                            if (!response.ok) throw new Error('دریافت پیام‌ها ناموفق بود.');
                            return response.json();
                        })
                        .then(data => {
                            if (data.readMessageIds?.length) {
                                data.readMessageIds.forEach(messageId => {
                                    const messageElement = document.getElementById(`message-${messageId}`);
                                    const status = messageElement?.querySelector('.message-status');

                                    if (status && status.dataset.read !== 'true') {
                                        status.dataset.read = 'true';
                                        status.innerHTML = '<i class="fa fa-check-double text-[8px] leading-none" title="خوانده شد" aria-label="خوانده شد"></i>';
                                    }
                                });
                            }

                            if (data.html) {
                                this.appendMessages(data.html);
                                this.scrollToBottom();
                            }

                            this.lastId = data.lastId;
                        })
                        .catch(error => console.error(error))
                        .finally(() => {
                            this.polling = false;
                        });
                },

                appendMessages(html) {
                    if (!html) return;

                    const container = document.createElement('div');
                    container.innerHTML = html;

                    Array.from(container.children).forEach(messageElement => {
                        if (!messageElement.id || !document.getElementById(messageElement.id)) {
                            this.$refs.list.appendChild(messageElement);
                        }
                    });
                },

                scrollToBottom() {
                    this.$nextTick(() => {
                        this.$refs.list.scrollTop = this.$refs.list.scrollHeight;
                    });
                },

                destroy() {
                    clearInterval(this.pollTimer);
                },
            }));
        });
    </script>
</x-layout>