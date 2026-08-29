<x-layout title="ویرایش پست">
    <div class="w-full max-w-md mx-auto mt-10 mb-24 px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <div class="mb-8 flex items-center gap-3">
                <x-back-button :href="route('posts.show', $post)" label="بازگشت به پست" />
                <h2 class="text-2xl font-bold text-gray-900">ویرایش پست</h2>
            </div>

            <form method="POST" action="{{ route('posts.update', $post) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <x-inputs.text-area
                    id="body"
                    name="body"
                    label="متن پست"
                    value="{{ old('body', $post->body) }}"
                    placeholder="متن پست را وارد کن..." />

                @if($post->media->isNotEmpty())
                <p class="text-xs text-gray-400">رسانه‌های این پست در ویرایش متن حفظ می‌شوند.</p>
                @endif

                <button
                    type="submit"
                    class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-3 rounded-xl transition-colors">
                    ذخیره تغییرات
                </button>
            </form>
        </div>
    </div>
</x-layout>