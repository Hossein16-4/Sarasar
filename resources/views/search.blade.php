<x-layout title="جستجو">
    <div class="mx-auto mb-24 mt-5 w-full max-w-6xl px-4">
        <form method="GET" action="{{ route('search') }}" class="mb-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" x-data="{ type: @js($type), hasStars: @js($minimumStars !== null) }">
            <div class="grid lg:grid-cols-[17rem_minmax(0,1fr)]" dir="rtl">
                <aside class="order-2 border-t border-slate-200 bg-slate-50/80 px-5 py-5 lg:order-1 lg:border-l lg:border-t-0">
                    <div class="mb-5 flex items-center gap-2 border-b border-slate-200 pb-4">
                        <i class="fas fa-sliders text-cyan-700" aria-hidden="true"></i>
                        <h2 class="font-bold text-slate-900">فیلتر نتایج</h2>
                    </div>

                    <div class="mb-5">
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="search-type">نوع حساب</label>
                        <select id="search-type" name="type" x-model="type" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm text-slate-800 focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100">
                            <option value="all" @selected($type==='all' )>هتل‌ها و کاربران عادی</option>
                            <option value="hotel" @selected($type==='hotel' )>هتل‌ها</option>
                            <option value="customer" @selected($type==='customer' )>کاربران عادی</option>
                        </select>
                    </div>

                    <div class="mb-5" x-show="type !== 'customer'" x-cloak>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="search-stars">حداقل ستاره هتل</label>
                        <select id="search-stars" name="stars" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm text-slate-800 focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100">
                            <option value="" @selected($minimumStars===null)>بدون فیلتر</option>
                            @foreach(range(1, 5) as $starCount)
                            <option value="{{ $starCount }}" @selected($minimumStars===$starCount)>{{ $starCount }} ستاره به بالا</option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-xs leading-relaxed text-slate-500">هتل‌هایی با این تعداد ستاره یا بیشتر نمایش داده می‌شوند.</p>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-slate-700" for="search-followers">حداقل دنبال‌کننده</label>
                        <select id="search-followers" name="followers" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-sm text-slate-800 focus:border-cyan-600 focus:outline-none focus:ring-2 focus:ring-cyan-100">
                            <option value="" @selected($minimumFollowers===null)>بدون محدودیت</option>
                            @foreach([1000 => '1K', 10000 => '10K', 100000 => '100K', 1000000 => '1M', 10000000 => '10M'] as $followerCount => $followerLabel)
                            <option value="{{ $followerCount }}" @selected($minimumFollowers===$followerCount)>{{ $followerLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                </aside>

                <div class="order-1 min-w-0 px-5 py-6 sm:px-7 sm:py-8 lg:order-2">
                    <div class="mb-6">
                        <p class="mb-1 text-sm font-semibold text-cyan-700">جستجوی حساب‌ها</p>
                        <h1 class="text-xl font-bold text-slate-900">هتل یا کاربر موردنظرت را پیدا کن</h1>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                        <x-inputs.text
                            id="search-query"
                            name="q"
                            label="نام یا نام کاربری"
                            :value="$query"
                            placeholder="مثلاً نام هتل یا @username"
                            wrapper-class="min-w-0 flex-1 !mb-0"
                            container-class="h-14 rounded-lg border-slate-300 focus-within:border-cyan-600"
                            input-class="h-14 px-4 text-base focus:border-cyan-600" />
                        <button type="submit" class="inline-flex h-14 shrink-0 items-center justify-center gap-2 rounded-lg bg-cyan-700 px-8 text-base font-semibold text-white transition hover:bg-cyan-800 focus:outline-none focus:ring-2 focus:ring-cyan-500 focus:ring-offset-2">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            جستجو
                        </button>
                    </div>

                    <div class="mt-4 max-w-md" x-show="type !== 'customer'" x-cloak>
                        <x-inputs.text
                            id="search-city"
                            name="city"
                            label="شهر هتل"
                            :value="$city"
                            placeholder="اختیاری"
                            wrapper-class="!mb-0"
                            container-class="rounded-lg border-slate-300 focus-within:border-cyan-600"
                            input-class="py-3 text-sm focus:border-cyan-600"
                            x-bind:disabled="type === 'customer'" />
                    </div>
                </div>
            </div>
        </form>

        @if(!$hasSearch)
        <p class="mt-12 text-center text-gray-400">برای جستجو، نام یا نام کاربری را وارد کن یا فیلترها را انتخاب کن.</p>
        @elseif($users->isEmpty())
        <p class="text-center text-gray-400 mt-16">نتیجه‌ای برای جستجوی انجام‌شده پیدا نشد.</p>
        @else
        <div class="space-y-3">
            @foreach($users as $user)
            @php
            $followerCount = $user->followers_count;
            $followerCountLabel = $followerCount >= 1000000
            ? rtrim(rtrim(number_format($followerCount / 1000000, 1), '0'), '.') . 'M'
            : ($followerCount >= 1000
            ? rtrim(rtrim(number_format($followerCount / 1000, 1), '0'), '.') . 'K'
            : number_format($followerCount));
            @endphp
            <div class="flex items-center gap-3 bg-white rounded-2xl border border-gray-100 p-3">
                <a href="{{ $user->username ? route('profiles.show', ['user' => $user->username]) : route('profiles.show.id', $user) }}" class="flex items-center gap-3 flex-1 min-w-0">
                    <img
                        src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}"
                        alt="{{ $user->name }}"
                        class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-900 truncate">{{ $user->name }}</p>
                        <p class="truncate text-xs text-gray-500">
                            {{ $user->isHotel() ? 'هتل' : 'کاربر عادی' }}
                            @if($user->isHotel() && $user->hotel?->city)
                            · {{ $user->hotel->city }}
                            @endif
                            @if($user->username)
                            · {{ '@' . $user->username }}
                            @endif
                        </p>
                        <p class="mt-1 text-xs text-gray-400">{{ $followerCountLabel }} دنبال‌کننده</p>
                    </div>
                </a>
                <x-follow-button :user="$user" />
            </div>
            @endforeach
        </div>

        {{ $users->links() }}
        @endif
    </div>
</x-layout>