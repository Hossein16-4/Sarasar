<!-- Smile, breathe, and go slowly. - Thich Nhat Hanh -->
<nav class="fixed inset-y-0 right-0 z-50 hidden w-64 border-l border-slate-200 bg-white px-5 py-7 md:block">
    <div class="flex h-full flex-col">
        <a href="{{ route('home') }}" class="mb-10 flex w-full justify-center px-3 text-3xl font-bold tracking-tight text-slate-900" style="font-family: 'Outfit', sans-serif;" dir="ltr">
            SaraSar
        </a>

        <div class="space-y-2">
            <x-nav-link url="{{ route('home') }}" :active="request()->is('/')" icon="house" iconStyle="solid">خانه</x-nav-link>
            <x-nav-link url="{{ route('search') }}" :active="request()->is('search')" icon="search">جستجو</x-nav-link>
            <x-nav-link
                url="{{ route('messages.index') }}"
                :active="request()->is('messages*')"
                icon="message"
                iconStyle="solid"
                :badge="$unreadMessagesCount"
                badgeKey="messages">
                پیام‌ها
            </x-nav-link>
            <x-nav-link url="{{ route('settings.index') }}" :active="request()->is('settings*')" icon="gear">تنظیمات</x-nav-link>
        </div>

        @if(!auth()->user()->isBanned())
        <a href="{{ route('posts.create') }}" class="mt-7 flex items-center justify-center gap-2 rounded-xl bg-cyan-600 px-4 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-cyan-700">
            <i class="fas fa-plus"></i>
            <span>ایجاد پست</span>
        </a>
        @endif

        <a href="{{ route('settings.profile.edit') }}" class="mt-auto flex items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:bg-slate-50">
            <img
                src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : asset('images/default-avatar.png') }}"
                alt="{{ auth()->user()->name }}"
                class="h-10 w-10 rounded-full object-cover">
            <span class="min-w-0 text-sm font-semibold text-slate-700">{{ auth()->user()->name }}</span>
        </a>
    </div>
</nav>

<nav class="fixed inset-x-0 bottom-0 z-50 border-t border-slate-200 bg-white/95 px-2 pb-[env(safe-area-inset-bottom)] shadow-[0_-6px_20px_rgba(15,23,42,0.06)] backdrop-blur md:hidden">
    <div class="mx-auto flex h-16 max-w-lg items-stretch justify-around">
        <x-nav-link url="{{ route('home') }}" :active="request()->is('/')" icon="home" :mobile="true">خانه</x-nav-link>
        <x-nav-link url="{{ route('search') }}" :active="request()->is('search')" icon="search" :mobile="true">جستجو</x-nav-link>
        @if(!auth()->user()->isBanned())
        <a href="{{ route('posts.create') }}" class="-mt-3 flex min-w-16 flex-col items-center justify-center gap-1 text-xs font-semibold text-cyan-700">
            <span class="flex h-11 w-11 items-center justify-center rounded-full bg-cyan-600 text-xl text-white shadow-lg shadow-cyan-600/25"><i class="fas fa-plus"></i></span>
            <span>ایجاد</span>
        </a>
        @endif
        <x-nav-link url="{{ route('messages.index') }}" :active="request()->is('messages*')" icon="message" iconStyle="solid" :mobile="true" :badge="$unreadMessagesCount" badgeKey="messages">پیام‌ها</x-nav-link>
        <x-nav-link url="{{ route('settings.index') }}" :active="request()->is('settings*')" icon="gear" :mobile="true">تنظیمات</x-nav-link>
    </div>
</nav>