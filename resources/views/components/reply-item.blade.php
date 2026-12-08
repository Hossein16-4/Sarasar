<!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
@props(['reply'])

<div class="flex gap-2" id="comment-{{ $reply->id }}" x-data="{
    editing: false,
    body: @js($reply->body),
    draft: @js($reply->body),
    pending: false,

    save() {
        const body = this.draft.trim();
        if (this.pending || !body) return;
        this.pending = true;

        fetch('{{ route('posts.comments.update', [$reply->post_id, $reply]) }}', {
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

        fetch('{{ route('posts.comments.destroy', [$reply->post_id, $reply]) }}', {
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
    <img
        src="{{ $reply->user->avatar ? asset('storage/' . $reply->user->avatar) : asset('images/default-avatar.png') }}"
        alt="{{ $reply->user->name }}"
        class="w-6 h-6 rounded-full object-cover flex-shrink-0">
    <div>
        <div x-show="!editing" class="bg-gray-100 rounded-2xl px-3 py-1.5">
            <p class="text-xs font-semibold text-gray-900">{{ $reply->user->name }}</p>
            <p class="text-sm text-gray-800 whitespace-pre-line" x-text="body"></p>
        </div>
        <form x-show="editing" x-cloak @submit.prevent.stop="save()" class="flex gap-2">
            <input x-model="draft" type="text" maxlength="1000" class="flex-1 text-sm border border-gray-200 rounded-full px-3 py-1.5 focus:outline-none focus:border-blue-400">
            <button type="submit" class="text-blue-600 font-medium text-xs">ذخیره</button>
            <button type="button" @click="editing = false; draft = body" class="text-gray-500 font-medium text-xs">لغو</button>
        </form>
        <div class="flex items-center gap-3 px-1">
            <span class="text-xs text-gray-400">{{ $reply->created_at->diffForHumans() }}</span>
            @if($reply->user_id === auth()->id() && !auth()->user()->isBanned())
            <button type="button" @click="draft = body; editing = true" class="text-xs text-gray-500 font-medium">ویرایش</button>
            <button type="button" @click="remove()" class="text-xs text-red-500 font-medium">حذف</button>
            @endif
        </div>
    </div>
</div>