<x-layout>
    <div class="w-full max-w-md mx-auto mt-10 mb-24 px-4">
        <div
            class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8"
            x-data="{ role: '{{ old('role', 'customer') }}' }">

            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">افتتاح حساب</h2>
                <p class="text-sm text-gray-500 mt-2">برای استفاده از سراسر ثبت‌نام کنید</p>
            </div>
            <div class="grid grid-cols-2 gap-3 mb-6">
                <button
                    type="button"
                    @click="role = 'customer'"
                    :class="role === 'customer' ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-500'"
                    class="border rounded-xl py-3 text-sm font-medium transition-colors">
                    مشتری
                    <i class="fa-solid fa-user text-sm mr-1"></i>
                </button>
                <button
                    type="button"
                    @click="role = 'hotel'"
                    :class="role === 'hotel' ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-200 text-gray-500'"
                    class="border rounded-xl py-3 text-sm font-medium transition-colors">
                    هتل / اقامتگاه
                    <i class="fa-solid fa-hotel text-sm mr-1"></i>
                </button>
            </div>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-1">
                @csrf
                <input type="hidden" name="role" :value="role">

                <x-inputs.text
                    id="name"
                    name="name"
                    label="نام"
                    placeholder="نام"
                    direction="rtl"
                    required
                    minlength="2"
                    maxlength="255" />

                <x-inputs.text
                    id="email"
                    name="email"
                    type="email"
                    label="ایمیل"
                    placeholder="email@example.com"
                    direction="ltr"
                    required
                    maxlength="255" />
                <x-inputs.text
                    id="username"
                    name="username"
                    label="نام کاربری (اختیاری)"
                    placeholder="username"
                    direction="ltr"
                    prefix="@"
                    maxlength="30" />

                <div x-show="role === 'hotel'" x-cloak>
                    <x-inputs.text
                        id="city"
                        name="city"
                        label="شهر"
                        placeholder="مثلاً تهران"
                        direction="rtl"
                        maxlength="255" />

                    <x-inputs.text
                        id="address"
                        name="address"
                        label="آدرس (اختیاری)"
                        placeholder="آدرس دقیق اقامتگاه"
                        direction="rtl"
                        maxlength="255" />

                    <x-inputs.star-rating
                        name="star_rating"
                        label="امتیاز ستاره‌ای هتل(اختیاری)"
                        value="{{ old('star_rating') }}" />

                </div>

                <x-inputs.password-input
                    id="password"
                    name="password"
                    label="رمز عبور"
                    hint="حداقل ۸ کاراکتر، فقط حروف و اعداد انگلیسی"
                    required
                    minlength="8"
                    maxlength="72"
                    pattern="[A-Za-z0-9]+"
                    title="فقط حروف و اعداد انگلیسی مجاز است" />

                <x-inputs.password-input
                    id="password_confirmation"
                    name="password_confirmation"
                    label="تکرار رمز عبور"
                    required
                    minlength="8" />

                <div class="mb-4">
                    <label class="block text-gray-700 mb-1" for="bio">بیوگرافی</label>
                    <textarea id="bio" name="bio" rows="3" maxlength="1000" class="w-full rounded border px-4 py-2 focus:outline-none @error('bio') border-red-500 @enderror">{{ old('bio') }}</textarea>
                    @error('bio')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-3 rounded-xl transition-colors">
                    ثبت‌نام
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                حساب کاربری دارید؟
                <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    ورود
                </a>
            </p>
        </div>
    </div>

    <script>
        document.querySelector('form')?.addEventListener('submit', function(e) {
            const pass = document.getElementById('password');
            const confirm = document.getElementById('password_confirmation');

            if (pass && confirm && pass.value !== confirm.value) {
                e.preventDefault();
                confirm.setCustomValidity('رمز و تکرار آن یکسان نیستند');
                confirm.reportValidity();
            } else if (confirm) {
                confirm.setCustomValidity('');
            }
        });

        document.getElementById('password_confirmation')?.addEventListener('input', function() {
            this.setCustomValidity('');
        });
    </script>
</x-layout>