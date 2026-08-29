<x-layout title="مدیریت پست‌ها">
    <div class="max-w-2xl mx-auto mt-8 px-4 mb-24">
        <div class="mb-4 flex items-center gap-3">
            <x-back-button :href="route('admin.dashboard')" label="بازگشت به داشبورد" />
            <h1 class="text-xl font-bold text-gray-900">مدیریت پست‌ها</h1>
        </div>
        <div class="space-y-2">
            @foreach($posts as $post)
            <div class="flex items-center justify-between bg-white rounded-2xl border border-gray-100 p-3">
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 truncate">{{ $post->user->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ Str::limit($post->body, 60) ?: '(بدون متن)' }}</p>
                    <p class="text-xs text-gray-400">{{ $post->likes_count }} لایک · {{ $post->comments_count }} کامنت</p>
                </div>

                <div class="flex gap-2 flex-shrink-0">
                    <a href="{{ route('posts.show', $post) }}" class="text-xs px-3 py-1.5 rounded-full bg-gray-100 text-gray-700">مشاهده</a>


                </div>
            </div>
            @endforeach
        </div>

        {{ $posts->links() }}
    </div>
</x-layout>