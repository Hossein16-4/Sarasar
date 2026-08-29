<x-layout title="جستجو">
    <div class="w-full max-w-xl mx-auto px-4 mt-4 mb-24">
        <form method="GET" action="{{ route('search') }}" class="mb-4 flex items-center">
            <x-inputs.text
                id="search-query"
                name="q"
                :value="$query"
                placeholder="نام هتل یا یوزرنیم"
                wrapper-class="min-w-0 flex-1 !mb-0"
                container-class="border-gray-200 rounded-r-full"
                input-class="py-2.5 text-sm focus:border-blue-400" />
            <x-inputs.text
                id="search-city"
                name="city"
                :value="$city"
                placeholder="شهر هتل"
                wrapper-class="min-w-0 flex-1 !mb-0"
                container-class="border-gray-200 rounded-l-full"
                input-class="py-2.5 text-sm focus:border-blue-400" />
            <button type="submit" class="self-start flex-none rounded-full bg-blue-500 px-5 py-2.5 text-sm text-white transition hover:bg-blue-600">
                جستجو
            </button>
        </form>

        @if($query === '' && $city === '')
        <p class="text-center text-gray-400 mt-16">برای جستجو، نام هتل یا یوزرنیم و شهر را وارد کن.</p>
        @elseif($hotels->isEmpty())
        <p class="text-center text-gray-400 mt-16">نتیجه‌ای برای جستجوی انجام‌شده پیدا نشد.</p>
        @else
        <div class="space-y-3">
            @foreach($hotels as $hotelUser)
            <div class="flex items-center gap-3 bg-white rounded-2xl border border-gray-100 p-3">
                <a href="{{ route('hotels.show', $hotelUser->hotel) }}" class="flex items-center gap-3 flex-1 min-w-0">
                    <img
                        src="{{ $hotelUser->avatar ? asset('storage/' . $hotelUser->avatar) : asset('images/default-avatar.png') }}"
                        class="w-12 h-12 rounded-full object-cover flex-shrink-0">
                    <div class="min-w-0">
                        <p class="font-semibold text-gray-900 truncate">{{ $hotelUser->name }}</p>
                        <p class="text-xs text-gray-400">{{ $hotelUser->hotel->city }} · {{ '@' . $hotelUser->hotel->username }}</p>
                    </div>
                </a>
                <x-follow-button :user="$hotelUser" />
            </div>
            @endforeach
        </div>

        {{ $hotels->links() }}
        @endif
    </div>
</x-layout>