@props([
'label',
'name',
'type' => 'text',
'value' => ''
])

<div>

    <label for="{{ $name }}">
        {{ $label }}
    </label>

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ old($name, $value) }}"
        {{ $attributes }}>

    @error($name)
    <div>{{ $message }}</div>
    @enderror

</div>