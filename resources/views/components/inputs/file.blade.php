<!-- Be present above all else. - Naval Ravikant -->
@props(['id', 'name', 'label' => null, 'accept' => null])

<div class="mb-4">
    @if($label)
    <label class="block text-gray-700 mb-1" for="{{ $id }}">{{ $label }}</label>
    @endif
    <input
        id="{{ $id }}"
        type="file"
        name="{{ $name }}"
        @if($accept) accept="{{ $accept }}" @endif
        class="block w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 border border-gray-200 rounded-xl bg-white focus:outline-none @error($name) border-red-500 @enderror" />
    @error($name)
    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>