<!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
@props(['comment'])

<div class="py-3" id="comment-{{ $comment->id }}" x-data="{
    editing: false,
    body: @js($comment->body),
    draft: @js($comment->body),
    pending: false,

    save() {
        const body = this.draft.trim();
        if (this.pending || !body) return;
        this.pending = true;

        fetch('{{ route('posts.comments.update', [$comment->post_id, $comment]) }}', {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ body }),
        })
            .then(response => response.json())
            .then(data => {
                this.body = data.body;
                this.draft = data.body;
                this.editing = false;
            })
            .finally(() => {
                this.pending = false;
            });
    },

    remove() {
        if (this.pending || !confirm('این دیدگاه حذف شود؟')) return;
        this.pending = true;

        fetch('{{ route('posts.comments.destroy', [$comment->post_id, $comment]) }}', {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                'Accept': 'application/json',
            },
        })
            .then(response => response.json())
            .then(data => {
                $dispatch('comment-deleted', { count: data.count });
                $el.remove();
            })
            .finally(() => {
                this.pending = false;
            });
    },
}">
    <div class="flex gap-2">
        <img
            src="{{ $comment->user->avatar ? asset('storage/' . $comment->user->avatar) : asset('images/default-avatar.png') }}"
            alt="{{ $comment->user->name }}"
            class="w-8 h-8 rounded-full object-cover flex-shrink-0">

        <div class="flex-1" x-data="{ replying: false }">
            <div x-show="!editing" class="bg-gray-100 rounded-2xl px-3 py-2">
                <p class="text-sm font-semibold text-gray-900">{{ $comment->user->name }}</p>
                <p class="text-sm text-gray-800 whitespace-pre-line" x-text="body"></p>
            </div>

            <form x-show="editing" x-cloak @submit.prevent.stop="save()" class="flex gap-2">
                <input x-model="draft" type="text" maxlength="1000" class="flex-1 text-sm border border-gray-200 rounded-full px-3 py-1.5 focus:outline-none focus:border-blue-400">
                <button type="submit" class="text-blue-600 font-medium text-xs">ذخیره</button>
                <button type="button" @click="editing = false; draft = body" class="text-gray-500 font-medium text-xs">لغو</button>
            </form>

            <div class="flex items-center gap-3 mt-1 px-1">
                <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                @if(!auth()->user()->isBanned())
                <button type="button" @click="replying = !replying" class="text-xs text-gray-500 font-medium">
                    پاسخ
                </button>
                @endif
                @if($comment->user_id === auth()->id() && !auth()->user()->isBanned())
                <button type="button" @click="draft = body; editing = true" class="text-xs text-gray-500 font-medium">ویرایش</button>
                <button type="button" @click="remove()" class="text-xs text-red-500 font-medium">حذف</button>
                @endif
            </div>

            @if(!auth()->user()->isBanned())
            <form
                x-show="replying"
                x-cloak
                class="mt-2 flex gap-2"
                @submit.prevent.stop="
                    $dispatch('submit-comment', { body: $refs.replyInput.value, parentId: {{ $comment->id }} });
                    $refs.replyInput.value = '';
                    replying = false;
                ">
                <input
                    x-ref="replyInput"
                    type="text"
                    placeholder="پاسخت رو بنویس..."
                    class="flex-1 text-sm border border-gray-200 rounded-full px-3 py-1.5 focus:outline-none focus:border-blue-400">
                <button type="submit" class="text-blue-600 font-medium text-xs">ارسال</button>
            </form>
            @endif

            <div id="replies-{{ $comment->id }}" class="mt-2 mr-2 border-r-2 border-gray-100 pr-3 space-y-2">
                @foreach($comment->replies as $reply)
                <x-reply-item :reply="$reply" />
                @endforeach
            </div>
        </div>
    </div>
</div>