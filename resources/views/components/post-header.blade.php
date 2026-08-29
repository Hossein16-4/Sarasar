<!-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca -->
{{-- resources/views/components/post-header.blade.php --}}
@props(['post'])

<div class="flex items-center gap-3 p-4">
    <a href="{{ route('hotels.show', $post->user->hotel) }}" class="flex items-center gap-3 flex-1 min-w-0">
        <!-- <a href="{{ route('posts.show', $post) }}" class="flex items-center gap-3 flex-1 min-w-0"> -->
        <img
            src="{{ $post->user->avatar ? asset('storage/' . $post->user->avatar) : asset('images/default-avatar.png') }}"
            alt="{{ $post->user->name }}"
            class="w-10 h-10 rounded-full object-cover flex-shrink-0">
        <div class="min-w-0">
            <p class="font-semibold text-gray-900 truncate">{{ $post->user->name }}</p>
            <p class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</p>
        </div>
    </a>

    @if(auth()->user()->isCustomer() && auth()->id() !== $post->user_id)
    <div
        x-data="{
            following: {{ $post->user->followed_by_me ? 'true' : 'false' }},
            pending: false,

            toggle() {
                if (this.pending) return;
                this.pending = true;

                this.following = !this.following;

                fetch('{{ route('hotels.follow.toggle', $post->user) }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                        'Accept': 'application/json',
                    },
                })
                    .then(response => response.json())
                    .then(data => {
                        this.following = data.following;
                        window.location.reload();
                    })
                    .catch(() => {
                        this.following = !this.following;
                    })
                    .finally(() => {
                        this.pending = false;
                    });
            },
        }">
        <button
            type="button"
            @click="toggle()"
            :disabled="pending"
            class="follow-action"
            :class="following ? 'follow-action--following' : ''">
            <p
                x-text="following ? 'دنبال می‌کنید' : 'دنبال کردن'"
                :data-text="following ? 'دنبال می‌کنید' : 'دنبال کردن'"></p>
        </button>
    </div>
    @endif
</div>