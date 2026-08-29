@props([
'id',
'name',
'label' => null,
'options' => [],
'placeholder' => null,
])

<div class="mb-4">
    @if($label)
    <label class="block text-gray-700 mb-1" for="{{ $id }}">{{ $label }}</label>
    @endif

    <select
        id="{{ $id }}"
        name="{{ $name }}"
        {{ $attributes }}
        class="w-full px-4 py-2 border rounded text-start focus:outline-none @error($name) border-red-500 @enderror">

        @if($placeholder)
        <option value="" @selected(old($name)===null)>{{ $placeholder }}</option>
        @endif

        @foreach($options as $value => $text)
        <option value="{{ $value }}" @selected((string) old($name)===(string) $value)>{{ $text }}</option>
        @endforeach
    </select>

    @error($name)
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>