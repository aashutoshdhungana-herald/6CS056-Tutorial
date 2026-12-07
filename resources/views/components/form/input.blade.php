@props([
'label',
'name',
'type' => 'text',
'value' => ''
])

<div class="mb-4">

    <label for="{{ $name }}"
        class="block text-sm font-medium text-gray-700 mb-1">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge([
            'class' => 'w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500'
        ]) }}>

    @error($name)
    <div class="text-sm text-red-600 mt-1">
        {{ $message }}
    </div>
    @enderror

</div>