<x-layout title="امنیت">
    <div class="w-full max-w-md mx-auto mt-10 mb-24 px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <div class="mb-8 flex items-center gap-3">
                <x-back-button :href="route('settings.index')" label="بازگشت به تنظیمات" />
                <h2 class="text-2xl font-bold text-gray-900">امنیت</h2>
            </div>

            <form method="POST" action="{{ route('settings.security.update') }}" class="space-y-1">
                @csrf
                @method('PUT')

                <x-inputs.password-input
                    id="current_password"
                    name="current_password"
                    label="رمز عبور فعلی"
                    required />

                <x-inputs.password-input
                    id="password"
                    name="password"
                    label="رمز عبور جدید"
                    hint="حداقل ۸ کاراکتر، فقط حروف و اعداد انگلیسی"
                    required
                    minlength="8"
                    maxlength="72"
                    pattern="[A-Za-z0-9]+"
                    title="فقط حروف و اعداد انگلیسی مجاز است" />

                <x-inputs.password-input
                    id="password_confirmation"
                    name="password_confirmation"
                    label="تکرار رمز عبور جدید"
                    required
                    minlength="8" />

                <button
                    type="submit"
                    class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-3 rounded-xl transition-colors inline-flex items-center justify-center gap-2">
                    <i class="fa-solid fa-key"></i>
                    <span>تغییر رمز عبور</span>
                </button>
            </form>
        </div>
    </div>
</x-layout>