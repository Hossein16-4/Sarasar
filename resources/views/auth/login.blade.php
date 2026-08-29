<x-layout>
    <div class="w-full max-w-md mx-auto mt-10 mb-24 px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <div class="text-center mb-8">
                <h2 class="text-2xl font-bold text-gray-900">ورود به حساب</h2>
                <p class="text-sm text-gray-500 mt-2">به سراسر خوش آمدید</p>
            </div>

            <form method="POST" action="{{ route('login.authenticate') }}" class="space-y-1">
                @csrf
                <x-inputs.text
                    id="login"
                    name="login"
                    label="ایمیل یا نام کاربری هتل"
                    placeholder="email@example.com یا @hotel_username"
                    direction="ltr"
                    required
                    maxlength="255" />

                <x-inputs.password-input
                    id="password"
                    name="password"
                    label="رمز عبور"
                    required
                    minlength="8" />

                <label class="flex items-center gap-2 text-sm text-gray-600 mb-4">
                    <input type="checkbox" name="remember" class="rounded border-gray-300">
                    مرا به خاطر بسپار
                </label>

                <button
                    type="submit"
                    class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-3 rounded-xl transition-colors">
                    ورود
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                حساب کاربری ندارید؟
                <a href="{{ route('register') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                    افتتاح حساب
                </a>
            </p>
        </div>
    </div>
</x-layout>