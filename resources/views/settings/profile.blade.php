<x-layout title="ویرایش پروفایل">
    <div class="w-full max-w-md mx-auto mt-10 mb-24 px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <div class="mb-8 flex items-center gap-3">
                <x-back-button :href="route('settings.index')" label="بازگشت به تنظیمات" />
                <h2 class="text-2xl font-bold text-gray-900">ویرایش پروفایل</h2>
            </div>

            <form method="POST" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data" class="space-y-1">
                @csrf
                @method('PUT')

                <div class="flex flex-col items-center mb-6">
                    <img
                        src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}"
                        alt="عکس پروفایل"
                        class="w-24 h-24 rounded-full object-cover border mb-3">

                    <x-inputs.file id="avatar" name="avatar" />
                    @error('avatar')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <x-inputs.text
                    id="name"
                    name="name"
                    label="نام"
                    value="{{ $user->name }}"
                    direction="rtl"
                    required
                    maxlength="255" />

                @if($user->isHotel())
                <hr class="my-4">
                <p class="text-sm text-gray-500 mb-3">اطلاعات هتل</p>

                <x-inputs.text
                    id="city"
                    name="city"
                    label="شهر"
                    value="{{ old('city', $user->hotel->city) }}"
                    direction="rtl"
                    required
                    maxlength="255" />

                <x-inputs.text
                    id="address"
                    name="address"
                    label="آدرس (اختیاری)"
                    value="{{ old('address', $user->hotel->address) }}"
                    direction="rtl"
                    maxlength="255" />

                <x-inputs.star-rating
                    name="star_rating"
                    label="امتیاز ستاره‌ای هتل"
                    value="{{ old('star_rating', $user->hotel->star_rating) }}" />

                <div class="mb-4">
                    <label class="block text-gray-700 mb-1" for="bio">بیوگرافی</label>
                    <textarea
                        id="bio"
                        name="bio"
                        rows="4"
                        maxlength="1000"
                        class="w-full px-4 py-2 border rounded focus:outline-none @error('bio') border-red-500 @enderror">{{ old('bio', $user->hotel->bio) }}</textarea>
                    @error('bio')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <p class="text-xs text-gray-400 mb-4">
                    نام کاربری فعلاً از همین‌جا قابل تغییر نیست چون لینک‌های اشتراک‌گذاری‌شده رو خراب می‌کنه.
                </p>
                @endif
                <button
                    type="submit"
                    class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-3 rounded-xl transition-colors inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>ذخیره‌ی تغییرات</span>
                </button>
            </form>
        </div>
    </div>
</x-layout>