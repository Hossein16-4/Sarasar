@props([
'url' => '/',
'active' => false,
'icon' => null,
'iconStyle' => 'solid',
'mobile' => false,
'badge' => 0,
'badgeKey' => null,
])

@php
$badge = (int) $badge;
@endphp

<a href="{{ $url }}"
    {{ $attributes->class([
       'relative flex items-center justify-center flex-1 transition-colors rounded-2xl whitespace-nowrap',
       'flex-col gap-1 py-2 text-[11px]' => $mobile,
       'gap-1.5 px-3 py-3' => ! $mobile,
       'text-blue-600' => $active,
       'text-gray-600 hover:bg-blue-100' => ! $active,
   ]) }}>

    <span class="relative inline-flex items-center justify-center">
        @if($icon)
        <i class="fa-{{ $iconStyle }} fa-{{ $icon }} {{ $mobile ? 'text-2xl' : 'text-lg' }}"></i>
        @endif

        @if($badgeKey === 'messages')
        <span data-unread-messages-badge data-count="{{ $badge }}" class="absolute -top-1.5 -right-2 {{ $badge > 0 ? 'flex' : 'hidden' }} h-4 min-w-4 items-center justify-center">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-60"></span>
            <span class="relative inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold leading-none text-white">
                {{ $badge > 99 ? '99+' : $badge }}
            </span>
        </span>
        @elseif($badge > 0)
        <span data-count="{{ $badge }}" class="absolute -top-1.5 -right-2 flex h-4 min-w-4 items-center justify-center">
            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-60"></span>
            <span class="relative inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-bold leading-none text-white">
                {{ $badge > 99 ? '99+' : $badge }}
            </span>
        </span>
        @endif
    </span>

    @if(trim($slot) !== '')
    <span class="{{ $mobile ? 'leading-none' : 'text-sm' }}">{{ $slot }}</span>
    @endif
</a>