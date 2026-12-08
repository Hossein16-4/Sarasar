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
                    <p class="text-xs text-gray-400">
                        {{ $user->email }} · {{ $user->email === \App\Services\SupportMessenger::EMAIL ? 'اکانت پشتیبانی' : $user->role }} · {{ $user->isBanned() ? 'مسدود' : 'فعال' }}
                    </p>
                </div>

                @if($user->id !== auth()->id() && !$user->isAdmin() && $user->email !== \App\Services\SupportMessenger::EMAIL)
                <div class="flex flex-shrink-0 flex-wrap items-center justify-end gap-2">
                    <form method="POST" action="{{ route('admin.users.ban', $user) }}" x-data="{ sendMessage: false }" class="flex flex-wrap items-center gap-2">
                        @csrf
                        @method('PATCH')
                        @if(!$user->isBanned())
                        <label class="flex items-center gap-1.5 text-xs text-slate-600">
                            <input type="checkbox" name="send_support_message" value="1" x-model="sendMessage" class="rounded border-slate-300 text-cyan-700 focus:ring-cyan-600">
                            پیام پشتیبانی
                        </label>
                        <textarea
                            x-show="sendMessage"
                            x-cloak
                            name="support_message"
                            rows="2"
                            maxlength="2000"
                            class="w-full rounded-lg border border-slate-300 px-2 py-1.5 text-xs focus:border-cyan-600 focus:outline-none sm:w-64"
                            placeholder="متن پیام به کاربر">سلام، حساب شما به‌دلیل نقض قوانین سراسر موقتاً مسدود شده است. برای پیگیری با پشتیبانی در ارتباط باشید.</textarea>
                        @endif
                        <button type="submit" class="rounded-full px-3 py-1.5 text-xs font-medium {{ $user->isBanned() ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $user->isBanned() ? 'رفع مسدودیت' : 'مسدودکردن' }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('حذف این کاربر و تمام محتوای مرتبط با او غیرقابل‌بازگشت است. مطمئنید؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-full bg-red-100 px-3 py-1.5 text-xs font-medium text-red-700">حذف</button>
                    </form>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        {{ $users->links() }}
    </div>
</x-layout>