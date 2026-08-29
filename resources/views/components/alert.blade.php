<!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
@props(['type'])
@php
$isSuccess = $type === 'success';
@endphp

<div
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 5000)"
    x-show="show"
    x-transition:enter="transition duration-300 ease-out"
    x-transition:enter-start="translate-y-2 scale-95 opacity-0"
    x-transition:enter-end="translate-y-0 scale-100 opacity-100"
    x-transition:leave="transition duration-300 ease-in"
    x-transition:leave-start="translate-y-0 scale-100 opacity-100"
    x-transition:leave-end="translate-y-2 scale-95 opacity-0"
    role="alert"
    class="relative mb-5 overflow-hidden rounded-2xl border bg-white shadow-lg shadow-slate-200/60 md:fixed md:left-6 md:top-24 md:z-50 md:mb-0 md:w-96 md:max-w-[calc(100vw-3rem)] md:shadow-xl {{ $isSuccess ? 'border-emerald-200' : 'border-rose-200' }}"
    dir="rtl">
    <div class="flex items-start gap-3 p-4 sm:items-center sm:p-5 md:gap-2 md:p-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl text-lg md:h-9 md:w-9 md:text-base {{ $isSuccess ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
            <i class="fa-solid {{ $isSuccess ? 'fa-check' : 'fa-triangle-exclamation' }}" aria-hidden="true"></i>
        </div>

        <div class="min-w-0 flex-1">
            <p class="mb-1 text-sm font-bold md:mb-0.5 md:text-xs {{ $isSuccess ? 'text-emerald-800' : 'text-rose-800' }}">
                {{ $isSuccess ? 'عملیات موفق بود' : 'عملیات انجام نشد' }}
            </p>
            <p class="text-sm leading-6 text-slate-600 md:text-xs md:leading-5">{{ session($type) }}</p>
        </div>

        <button
            type="button"
            x-on:click="show = false"
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-slate-300 md:h-8 md:w-8"
            aria-label="بستن پیام">
            <i class="fa-solid fa-xmark" aria-hidden="true"></i>
        </button>
    </div>

    <div class="h-1 w-full bg-slate-100">
        <div class="h-full origin-right animate-[alert-progress_5s_linear_forwards] {{ $isSuccess ? 'bg-emerald-500' : 'bg-rose-500' }}"></div>
    </div>
</div>