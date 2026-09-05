<x-layout title="{{ $hotel->user->name }}">
    <div class="w-full max-w-xl mx-auto px-4 mt-6 mb-24">

        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 mb-4">
            <div class="flex items-start gap-4">
                <img
                    src="{{ $hotel->user->avatar ? asset('storage/' . $hotel->user->avatar) : asset('images/default-avatar.png') }}"
                    alt="{{ $hotel->user->name }}"
                    class="w-20 h-20 rounded-full object-cover flex-shrink-0">

                <div class="flex-1 min-w-0">
                    <h2 class="text-lg font-bold text-gray-900">{{ $hotel->user->name }}</h2>
                    <div class="flex items-center gap-2 mt-1">
                        <p class="text-sm text-gray-400" dir="ltr">{{ '@' . $hotel->username }}</p>
                    </div>
                    @if($hotel->star_rating)
                    <div class="flex gap-0.5 mt-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-xs {{ $i <= $hotel->star_rating ? 'text-yellow-400' : 'text-gray-200' }}"></i>
                            @endfor
                    </div>
                    @endif
                </div>

                <div class="pt-1 flex items-center gap-2">
                    @if(auth()->user()->isCustomer())
                    <form method="POST" action="{{ route('messages.start', $hotel->user) }}">
                        @csrf
                        <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-full border border-gray-200 text-gray-600 transition hover:bg-gray-50" title="ارسال پیام">
                            <i class="fas fa-comment"></i>
                        </button>
                    </form>
                    @endif
                    <x-follow-button :user="$hotel->user" />
                </div>
            </div>

            @if($hotel->bio)
            <p class="text-sm text-gray-700 mt-4 whitespace-pre-line">{{ $hotel->bio }}</p>
            @endif

            <div class="flex items-center gap-4 mt-4 text-sm text-gray-500">
                <span><i class="fas fa-location-dot ml-1"></i>{{ $hotel->city }}</span>
                <span><strong class="text-gray-900">{{ $hotel->user->followers_count }}</strong> دنبال‌کننده</span>
                <span><strong class="text-gray-900">{{ $hotel->user->posts_count }}</strong> پست</span>
            </div>

        </div>

        <div class="grid grid-cols-3 gap-1">
            @forelse($posts as $post)
            @php $thumbnail = $post->media->first(); @endphp
            <a href="{{ route('posts.show', $post) }}" class="aspect-square bg-gray-100 relative overflow-hidden">
                @if($thumbnail)
                @if($thumbnail->type === 'video')
                <video src="{{ asset('storage/' . $thumbnail->path) }}" class="w-full h-full object-cover" muted></video>
                <i class="fas fa-play absolute top-1.5 left-1.5 text-white text-xs drop-shadow"></i>
                @else
                <img src="{{ asset('storage/' . $thumbnail->path) }}" class="w-full h-full object-cover">
                @endif
                @else
                <div class="w-full h-full flex items-center justify-center p-2">
                    <p class="text-xs text-gray-500 line-clamp-4 text-center">{{ $post->body }}</p>
                </div>
                @endif
            </a>
            @empty
            <div class="col-span-3 text-center text-gray-400 py-10">هنوز پستی منتشر نشده.</div>
            @endforelse
        </div>

        {{ $posts->links() }}
    </div>
</x-layout>