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
                    <div class="relative mb-3">
                        <img
                            id="avatar-preview"
                            src="{{ $user->avatar ? asset('storage/' . $user->avatar) : asset('images/default-avatar.png') }}"
                            alt="عکس پروفایل"
                            class="w-24 h-24 rounded-full object-cover border-2 border-gray-200 shadow-sm">
                    </div>

                    <x-inputs.file id="avatar" name="avatar" label="عکس پروفایل" accept="image/*" />

                    @if ($user->avatar)
                    <div class="mt-2 flex items-center justify-center">
                        <button
                            type="button"
                            id="remove-avatar-btn"
                            class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm font-medium text-red-700 transition hover:bg-red-100">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>حذف عکس فعلی</span>
                        </button>
                    </div>
                    <input type="hidden" name="remove_avatar" value="0" id="remove-avatar-input">
                    @endif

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
                <div class="mb-4">
                    <label class="block text-gray-700 mb-1" for="bio">بیوگرافی</label>
                    <textarea
                        id="bio"
                        name="bio"
                        rows="4"
                        maxlength="1000"
                        class="w-full px-4 py-2 border rounded focus:outline-none @error('bio') border-red-500 @enderror">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <x-inputs.text
                    id="username"
                    name="username"
                    label="نام کاربری (اختیاری)"
                    value="{{ $user->username }}"
                    direction="ltr"
                    prefix="@"
                    maxlength="30"
                    placeholder="old_username" />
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

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const defaultAvatarUrl = "{{ asset('images/default-avatar.png') }}";
            const avatarInput = document.getElementById('avatar');
            const avatarPreview = document.getElementById('avatar-preview');
            const removeAvatarBtn = document.getElementById('remove-avatar-btn');
            const removeAvatarInput = document.getElementById('remove-avatar-input');

            if (removeAvatarBtn && removeAvatarInput && avatarPreview) {
                removeAvatarBtn.addEventListener('click', () => {
                    const confirmed = window.confirm('آیا مطمئن هستید می‌خواهید عکس پروفایل را حذف کنید؟');

                    if (!confirmed) {
                        return;
                    }

                    removeAvatarInput.value = '1';
                    avatarPreview.src = defaultAvatarUrl;

                    if (avatarInput) {
                        avatarInput.value = '';
                    }
                });
            }

            if (!avatarInput || !avatarPreview) {
                return;
            }

            avatarInput.addEventListener('change', (event) => {
                const [file] = event.target.files;

                if (!file) {
                    return;
                }

                if (removeAvatarInput) {
                    removeAvatarInput.value = '0';
                }

                const reader = new FileReader();

                reader.onload = (loadEvent) => {
                    avatarPreview.src = loadEvent.target.result;
                };

                reader.readAsDataURL(file);
            });
        });
    </script>
</x-layout>