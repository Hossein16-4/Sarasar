<x-layout title="پست {{ $post->user->name }}">
    <div
        class="w-full max-w-2xl mx-auto mt-6 mb-24 px-4"
        x-data="{
            commentsOpen: {{ $openComments ? 'true' : 'false' }},
            commentsCount: {{ $post->comments_count }},
        }"
        @comments-count-updated.window="commentsCount = $event.detail.count"
        @comment-deleted.window="commentsCount = $event.detail.count">

        <x-post-card :post="$post" detail />

        <div
            class="border-t border-gray-100"
            x-data="{
        pending: false,

        submitComment(body, parentId) {
            body = body.trim();
            if (this.pending || !body) return;
            this.pending = true;
            fetch('{{ route('posts.comments.store', $post) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ body: body, parent_id: parentId }),
            })
                .then(response => response.json())
                .then(data => {
                    const target = data.parentId
                        ? document.getElementById('replies-' + data.parentId)
                        : document.getElementById('comments-list-root');

                    target.insertAdjacentHTML('beforeend', data.html);
                    document.getElementById('comments-count-{{ $post->id }}').textContent = data.count;
                    window.dispatchEvent(new CustomEvent('comments-count-updated', {
                        detail: { count: data.count },
                    }));
                })
                .finally(() => {
                    this.pending = false;
                });
        },
    }"
            @submit-comment="submitComment($event.detail.body, $event.detail.parentId)">

            <div
                x-show="commentsOpen"
                x-cloak
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 -translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 translate-y-0"
                x-transition:leave-end="opacity-0 -translate-y-2"
                class="px-4 pb-4">
                @if(!auth()->user()->isBanned())
                <form
                    class="flex gap-2 mb-4"
                    @submit.prevent.stop="
                $dispatch('submit-comment', { body: $refs.newCommentInput.value, parentId: null });
                $refs.newCommentInput.value = '';
            ">
                    <input
                        x-ref="newCommentInput"
                        type="text"
                        placeholder="دیدگاهت رو بنویس..."
                        class="flex-1 text-sm border border-gray-200 rounded-full px-4 py-2 focus:outline-none focus:border-blue-400">
                    <button type="submit" class="text-blue-600 font-medium text-sm px-2">ارسال</button>
                </form>
                @else
                <p class="mb-4 text-sm text-slate-500">حساب شما امکان ثبت دیدگاه ندارد.</p>
                @endif

                <div id="comments-list-root">
                    @foreach($comments as $comment)
                    <x-comment-item :comment="$comment" />
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layout>