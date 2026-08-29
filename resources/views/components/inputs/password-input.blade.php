@props([
'id',
'name',
'label' => null,
'placeholder' => '',
'hint' => null,
])

<div class="mb-4" x-data="{ show: false }">
    @if($label)
    <label class="block text-gray-700 mb-1" for="{{ $id }}">{{ $label }}</label>
    @endif

    <div class="relative">
        <input
            id="{{ $id }}"
            :type="show ? 'text' : 'password'"
            name="{{ $name }}"
            value="{{ old($name) }}"
            dir="ltr"
            {{ $attributes }}
            class="w-full px-4 py-2 pe-10 border rounded text-start focus:outline-none @error($name) border-red-500 @enderror"
            placeholder="{{ $placeholder }}" />

        <button type="button"
            class="absolute inset-y-0 right-0 px-3 text-gray-500"
            @click="show = !show"
            tabindex="-1">
            <i :class="show ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye'"></i>
        </button>
    </div>

    @if($hint)
    <p class="text-xs text-gray-500 mt-1 leading-tight">{{ $hint }}</p>
    @endif

    @error($name)
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>