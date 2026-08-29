@props([
'id',
'name',
'label' => null,
'type' => 'text',
'value' => '',
'placeholder' => '',
'direction' => 'rtl',
'prefix' => null,
'wrapperClass' => '',
'containerClass' => '',
'inputClass' => ''
])

@php
$old = old($name, $value);
$hasError = $errors->has($name);
@endphp

<div class="mb-4 {{ $wrapperClass }}">
    @if($label)
    <label class="block text-gray-700 mb-1" for="{{ $id }}">{{ $label }}</label>
    @endif
    <div
        class="flex items-stretch border rounded overflow-hidden {{ $hasError ? 'border-red-500' : 'border-gray-300' }} {{ $containerClass }}"
        dir="{{ $prefix ? 'ltr' : $direction }}">
        @if($prefix)
        <span class="flex items-center px-3 bg-gray-50 text-gray-400 select-none">
            {{ $prefix }}
        </span>
        @endif

        <input
            id="{{ $id }}"
            type="{{ $type }}"
            name="{{ $name }}"
            value="{{ $old }}"
            data-default-dir="{{ $direction }}"
            dir="{{ $old === '' || $old === null ? $direction : 'auto' }}"
            {{ $attributes->except('wrapper') }}
            class="w-full px-4 py-2 text-start focus:outline-none bg-transparent {{ $inputClass }}"
            placeholder="{{ $placeholder }}"
            oninput="
                if (!this.value) {
                    this.dir = this.dataset.defaultDir;
                } else {
                    this.dir = /[\u0600-\u06FF]/.test(this.value) ? 'rtl' : 'ltr';
                }
            " />
    </div>

    @error($name)
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>