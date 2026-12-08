<x-layout title="پنل مدیریت">
    <div class="max-w-2xl mx-auto mt-8 px-4 mb-24">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">پنل مدیریت</h1>

        <div class="grid grid-cols-2 gap-3 mb-6">
            <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                <p class="text-xs text-gray-500 mt-1">کل کاربران</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_hotels'] }}</p>
                <p class="text-xs text-gray-500 mt-1">هتل‌ها</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_customers'] }}</p>
                <p class="text-xs text-gray-500 mt-1">مشتری‌ها</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_posts'] }}</p>
                <p class="text-xs text-gray-500 mt-1">پست‌ها</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_reports'] }}</p>
                <p class="text-xs text-gray-500 mt-1">گزارش‌ها</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_comments'] }}</p>
                <p class="text-xs text-gray-500 mt-1">کامنت‌ها</p>
            </div>
            <div class="bg-white rounded-2xl border border-gray-100 p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ $stats['total_likes'] }}</p>
                <p class="text-xs text-gray-500 mt-1">لایک‌ها</p>
            </div>
        </div>

        <div class="space-y-2">
            <a href="{{ route('admin.users.index') }}" class="block bg-white rounded-2xl border border-gray-100 p-4 font-semibold text-gray-800">
                مدیریت کاربران <i class="fas fa-chevron-left float-left text-gray-300"></i>
            </a>
            <a href="{{ route('admin.posts.index') }}" class="block bg-white rounded-2xl border border-gray-100 p-4 font-semibold text-gray-800">
                مدیریت پست‌ها <i class="fas fa-chevron-left float-left text-gray-300"></i>
            </a>
            <a href="{{ route('admin.reports.index') }}" class="block bg-white rounded-2xl border border-gray-100 p-4 font-semibold text-gray-800">
                مدیریت گزارش‌ها <i class="fas fa-chevron-left float-left text-gray-300"></i>
            </a>
        </div>
    </div>
</x-layout>