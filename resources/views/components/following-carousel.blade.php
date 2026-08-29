@props(['items' => collect(), 'user'])

<section aria-label="پروفایل شما و صفحات دنبال‌شده" class="min-w-0 overflow-hidden" dir="rtl">
    <div class="flex items-start gap-4 overflow-x-auto pb-1 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        <a
            href="{{ $user->isHotel() && $user->hotel ? route('hotels.show', ['hotel' => $user->hotel->username]) : route('settings.profile.edit') }}"
            class="flex w-12 min-w-12 shrink-0 flex-col items-center gap-1"
            aria-label="پروفایل {{ $user->name }}">
            <div class="h-12 w-12 overflow-hidden rounded-full border-2 border-slate-300 bg-slate-100">
                <img
                    src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}"
                    alt="{{ $user->name }}"
                    class="h-full w-full object-cover">
            </div>
            <span class="max-w-12 truncate text-[11px] font-semibold leading-none text-slate-700">شما</span>
        </a>

        @if($items->isNotEmpty())
        <span class="mt-1 h-12 w-px shrink-0 bg-slate-200" aria-hidden="true"></span>

        @foreach($items as $followedUser)
        <div class="flex w-12 min-w-12 shrink-0 flex-col items-center gap-1">
            <div class="rounded-full bg-gradient-to-br from-cyan-500 via-sky-500 to-blue-600 p-[2px]">
                <div class="h-12 w-12 overflow-hidden rounded-full border-2 border-white bg-slate-100">
                    <img
                        src="{{ $followedUser->avatar ? asset('storage/' . $followedUser->avatar) : asset('images/default-avatar.png') }}"
                        alt="{{ $followedUser->name }}"
                        class="h-full w-full object-cover">
                </div>
            </div>
            <span class="max-w-12 truncate text-center text-[11px] font-medium leading-none text-slate-700">
                {{ $followedUser->hotel?->username ?? $followedUser->name }}
            </span>
        </div>
        @endforeach
        @endif
    </div>
</section>