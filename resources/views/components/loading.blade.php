@props([
'variant' => 'spinner',
'text' => null,
'fullpage' => false,
])

<div {{ $attributes->class([
    'flex flex-col items-center justify-center gap-3',
    'fixed inset-0 z-[100] bg-white/70 backdrop-blur-[1px]' => $fullpage,
]) }}>
    @if($variant === 'spinner')
    <div class="w-10 h-10 border-4 border-gray-200 border-t-blue-600 rounded-full animate-spin"></div>

    @elseif($variant === 'circle')
    <div class="loader">
        <figure class="iconLoaderProgress">
            <svg class="iconLoaderProgressFirst" width="240" height="240">
                <circle cx="120" cy="120" r="100"></circle>
            </svg>

            <svg class="iconLoaderProgressSecond" width="240" height="240">
                <circle cx="120" cy="120" r="100"></circle>
            </svg>
        </figure>
    </div>

    @elseif($variant === 'dot-spinner')
    <div class="dot-spinner">
        <div class="dot-spinner__dot"></div>
        <div class="dot-spinner__dot"></div>
        <div class="dot-spinner__dot"></div>
        <div class="dot-spinner__dot"></div>
        <div class="dot-spinner__dot"></div>
        <div class="dot-spinner__dot"></div>
        <div class="dot-spinner__dot"></div>
        <div class="dot-spinner__dot"></div>
    </div>
    @endif

    @if($text)
    <span class="text-sm text-gray-600">{{ $text }}</span>
    @endif
</div>