<!-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Maria Skłodowska-Curie -->
@props(['post', 'detail' => false])

<div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden mb-4 {{ $detail ? 'md:shadow-xl' : '' }}">

    <x-post-header :post="$post" />

    @if($detail && auth()->id() === $post->user_id)
    <div class="flex items-center gap-3 px-4 pb-3">
        <a href="{{ route('posts.edit', $post) }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">ویرایش پست</a>
        <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('این پست حذف شود؟')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-medium text-red-500 hover:text-red-700">حذف پست</button>
        </form>
    </div>
    @endif

    @if($post->media->isNotEmpty())
    @if(!$detail)<a href="{{ route('posts.show', $post) }}">@endif
        <div class="flex overflow-x-auto snap-x snap-mandatory">
            @foreach($post->media as $item)
            <div class="w-full flex-shrink-0 snap-center {{ $detail ? 'aspect-[4/5] md:aspect-square' : 'aspect-square' }} bg-black">
                @if($item->type === 'video')
                <video
                    src="{{ asset('storage/' . $item->path) }}"
                    class="w-full h-full object-contain"
                    muted></video>
                @else
                <img
                    src="{{ asset('storage/' . $item->path) }}"
                    alt="رسانه‌ی پست"
                    class="w-full h-full object-contain">
                @endif
            </div>
            @endforeach
        </div>
        @if(!$detail)
    </a>@endif
    @endif

    @if($post->media->isEmpty() && $post->body)
    <div class="px-4 pt-1">
        <p class="text-gray-800 whitespace-pre-line {{ $detail ? '' : 'line-clamp-3' }}">{{ $post->body }}</p>
    </div>
    @endif

    <div class="flex items-center gap-4 px-4 pt-3">
        <div
            class="flex items-center gap-2"
            x-data="{
                liked: {{ $post->liked_by_me ? 'true' : 'false' }},
                count: {{ $post->likes_count }},
                heartPop: false,
                countPulse: false,
                pending: false,

                toggle() {
                    if (this.pending) return;
                    this.pending = true;

                    this.liked = !this.liked;
                    this.count += this.liked ? 1 : -1;

                    fetch('{{ route('posts.likes.toggle', $post) }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                            'Accept': 'application/json',
                        },
                    })
                        .then(response => response.json())
                        .then(data => {
                            this.liked = data.liked;
                            this.count = data.count;
                        })
                        .catch(() => {
                            this.liked = !this.liked;
                            this.count += this.liked ? 1 : -1;
                        })
                        .finally(() => {
                            this.pending = false;
                        });
                },
            }"
            x-init="
                $watch('liked', (value) => {
                    if (!value) return;
                    heartPop = true;
                    setTimeout(() => heartPop = false, 300);
                });
                $watch('count', () => {
                    countPulse = true;
                    setTimeout(() => countPulse = false, 300);
                });
            ">
            @if(!auth()->user()->isBanned())
            <button type="button" @click="toggle()" class="text-2xl">
                <i
                    class="fas fa-heart transition-colors"
                    :class="[liked ? 'text-red-500' : 'text-gray-300', heartPop && 'heart-pop']"></i>
            </button>
            @endif
            <span
                class="text-gray-600 text-sm font-medium"
                :class="countPulse && 'like-count-pulse'"
                x-text="count"></span>
        </div>

        @if($detail)
        <button
            type="button"
            @click="commentsOpen = !commentsOpen"
            class="flex items-center gap-2 text-gray-400 transition-colors duration-300"
            :class="commentsOpen ? 'text-blue-600' : ''">
            <i class="far fa-comment text-2xl transition-transform duration-300" :class="commentsOpen ? 'scale-110' : ''"></i>
            <span id="comments-count-{{ $post->id }}" class="text-gray-600 text-sm font-medium" x-text="commentsCount"></span>
        </button>
        @else
        <a href="{{ route('posts.show', $post) }}?comments=open" class="flex items-center gap-2 text-gray-400">
            <i class="far fa-comment text-2xl"></i>
            <span class="text-gray-600 text-sm font-medium">{{ $post->comments_count }}</span>
        </a>
        @endif

        <div class="flex items-center gap-2 text-gray-400">
            <i class="far fa-eye text-2xl"></i>
            <span class="text-gray-600 text-sm font-medium">{{ $post->views_count }}</span>
        </div>
    </div>

    @if($post->media->isNotEmpty() && $post->body)
    <div class="p-4">
        <p class="text-gray-800 whitespace-pre-line {{ $detail ? '' : 'line-clamp-3' }}">{{ $post->body }}</p>
    </div>
    @endif

</div>