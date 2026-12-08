@props(['items' => collect(), 'user'])

<section aria-label="پروفایل شما و صفحات دنبال‌شده" class="min-w-0 overflow-hidden" dir="rtl">
    <div class="flex items-start gap-2 overflow-x-auto px-1 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
        @php
        $userProfileUrl = $user->username
        ? route('profiles.show', ['user' => $user->username])
        : route('profiles.show.id', $user);
        @endphp
        <a
            href="{{ $userProfileUrl }}"
            class="group flex w-16 shrink-0 flex-col items-center gap-1.5 rounded-lg text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-600 focus-visible:ring-offset-2"
            aria-label="پروفایل {{ $user->name }}">
            <div class="h-14 w-14 overflow-hidden rounded-full border-2 border-slate-300 bg-slate-100 transition group-hover:border-cyan-500">
                <img
                    src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}"
                    alt="{{ $user->name }}"
                    class="h-full w-full object-cover">
            </div>
            <span class="max-w-16 truncate text-[11px] font-semibold leading-tight text-slate-700">شما</span>
        </a>

        @if($items->isNotEmpty())
        <span class="mt-1 h-14 w-px shrink-0 bg-slate-200" aria-hidden="true"></span>

        @foreach($items as $followedUser)
        @php
        $followedProfileUrl = $followedUser->username
        ? route('profiles.show', ['user' => $followedUser->username])
        : route('profiles.show.id', $followedUser);
        @endphp
        <a
            href="{{ $followedProfileUrl }}"
            class="group flex w-16 shrink-0 flex-col items-center gap-1.5 rounded-lg text-center focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-cyan-600 focus-visible:ring-offset-2"
            aria-label="پروفایل {{ $followedUser->name }}">
            <div class="rounded-full bg-gradient-to-br from-cyan-500 via-sky-500 to-blue-600 p-[2px] transition group-hover:scale-105">
                <div class="h-14 w-14 overflow-hidden rounded-full border-2 border-white bg-slate-100">
                    <img
                        src="{{ $followedUser->avatar ? asset('storage/' . $followedUser->avatar) : asset('images/default-avatar.png') }}"
                        alt="{{ $followedUser->name }}"
                        class="h-full w-full object-cover">
                </div>
            </div>
            <span class="max-w-16 truncate text-[11px] font-medium leading-tight text-slate-700">
                {{ $followedUser->username ?? $followedUser->name }}
            </span>
        </a>
        @endforeach
        @endif
    </div>
</section>