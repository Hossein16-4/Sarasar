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
                    <details class="relative">
                        <summary class="cursor-pointer list-none rounded-full bg-red-100 px-3 py-1.5 text-xs font-medium text-red-700">حذف</summary>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" x-data="{ sendMessage: false }" class="absolute left-0 z-20 mt-2 w-72 rounded-xl border border-slate-200 bg-white p-3 shadow-xl" onsubmit="return confirm('این پست حذف شود؟');">
                            @csrf
                            @method('DELETE')
                            <label class="flex cursor-pointer items-center gap-2 text-xs text-slate-700">
                                <input type="checkbox" name="send_support_message" value="1" x-model="sendMessage" class="rounded border-slate-300 text-cyan-700 focus:ring-cyan-600">
                                ارسال پیام پشتیبانی به صاحب پست
                            </label>
                            <textarea
                                x-show="sendMessage"
                                x-cloak
                                name="support_message"
                                rows="3"
                                maxlength="2000"
                                class="mt-2 w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs focus:border-cyan-600 focus:outline-none"
                                placeholder="متن پیام">سلام، پست شما به‌دلیل نقض قوانین سراسر حذف شد. برای پیگیری با پشتیبانی در ارتباط باشید.</textarea>
                            <button type="submit" class="mt-2 w-full rounded-lg bg-red-700 px-3 py-2 text-xs font-semibold text-white hover:bg-red-800">حذف پست</button>
                        </form>
                    </details>


                </div>
            </div>
            @endforeach
        </div>

        {{ $posts->links() }}
    </div>
</x-layout>