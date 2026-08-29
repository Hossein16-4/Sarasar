<x-layout title="مدیریت کاربران">
    <div class="max-w-2xl mx-auto mt-8 px-4 mb-24">
        <div class="mb-4 flex items-center gap-3">
            <x-back-button :href="route('admin.dashboard')" label="بازگشت به داشبورد" />
            <h1 class="text-xl font-bold text-gray-900">مدیریت کاربران</h1>
        </div>
        <div class="space-y-2">
            @foreach($users as $user)
            <div class="flex items-center justify-between bg-white rounded-2xl border border-gray-100 p-3">
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 truncate">
                        {{ $user->name }}

                    </p>
                    <p class="text-xs text-gray-400">{{ $user->email }} · {{ $user->role }}</p>
                </div>

                @if($user->id !== auth()->id() && !$user->isAdmin())
                <div class="flex gap-2 flex-shrink-0">
                    <form method="POST" action="#">
                        @csrf
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-full ">
                            آزاد/مسدود </button>
                    </form>

                    <form method="POST" action="#" onsubmit="return confirm('حذف این کاربر و تمام محتوای مرتبط با او غیرقابل‌بازگشت است. مطمئنید؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs px-3 py-1.5 rounded-full bg-red-100 text-red-700">حذف</button>
                    </form>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        {{ $users->links() }}
    </div>
</x-layout>