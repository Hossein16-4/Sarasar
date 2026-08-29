@props(['href' => null, 'label' => 'بازگشت'])

@php
$targetUrl = $href ?: route('home');
@endphp

<a
    href="{{ $targetUrl }}"
    aria-label="{{ $label }}"
    title="{{ $label }}"
    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-500 shadow-sm transition-all duration-200 hover:border-cyan-200 hover:bg-cyan-50 hover:text-cyan-600 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2">
    <i class="fas fa-arrow-right text-sm"></i>
</a>