@props([
'url' => '/',
'active' => false,
'icon' => null,
'iconStyle' => 'solid',
'mobile' => false,
])

<a href="{{ $url }}"
    {{ $attributes->class([
       'flex items-center justify-center flex-1 transition-colors rounded-2xl whitespace-nowrap',
    'flex-col gap-1 py-2 text-[11px]' => $mobile,
       'gap-1.5 px-3 py-3' => ! $mobile,
       'text-blue-600' => $active,
       'text-gray-600  hover:bg-blue-100' => ! $active,
   ]) }}>

    @if($icon)
    <i class="fa-{{ $iconStyle }} fa-{{ $icon }} {{ $mobile ? 'text-2xl' : 'text-lg' }}"></i>
    @endif

    @if(trim($slot) !== '')
    <span class="{{ $mobile ? 'leading-none' : 'text-sm' }}">{{ $slot }}</span>
    @endif
</a>