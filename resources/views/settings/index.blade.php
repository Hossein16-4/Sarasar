<x-layout title="تنظیمات">
    <div class="w-full max-w-md mx-auto mt-10 mb-24 px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sm:p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">تنظیمات</h2>

            <div class="space-y-3">
                <a href="{{ route('settings.profile.edit') }}"
                    class="flex items-center justify-between px-4 py-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <i class="fas fa-user text-gray-400"></i>
                    <span class="font-medium text-gray-800">پروفایل</span>
                    <i class="fas fa-chevron-left text-gray-400"></i>
                </a>

                <a href="{{ route('settings.security.edit') }}"
                    class="flex items-center justify-between px-4 py-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-colors">
                    <i class="fas fa-lock text-gray-400"></i>
                    <span class="font-medium text-gray-800">امنیت</span>
                    <i class="fas fa-chevron-left text-gray-400"></i>
                </a>
            </div>

            <div class="mt-8 pt-6 border-t border-gray-100 text-center">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">
                        <i class="fas fa-sign-out-alt mr-1"></i>
                        خروج از حساب
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-layout>