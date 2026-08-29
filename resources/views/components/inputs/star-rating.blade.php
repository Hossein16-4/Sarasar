<!-- Walk as if you are kissing the Earth with your feet. - Thich Nhat Hanh -->
@props([
'name' => 'star_rating',
'label' => null,
'value' => null, // مقدار فعلی یا old
])

@php
$selected = (int) old($name, $value);
@endphp

<div class="mb-4">
    @if($label)
    <label class="block text-gray-700 mb-2">{{ $label }}</label>
    @endif

    <div class="rating">
        @for($i = 5; $i >= 1; $i--)
        <input
            value="{{ $i }}"
            name="{{ $name }}"
            id="{{ $name }}_star{{ $i }}"
            type="radio"
            {{ $selected === $i ? 'checked' : '' }}>
        <label for="{{ $name }}_star{{ $i }}"></label>
        @endfor
    </div>

    @error($name)
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>