@props([
'type' => 'button'
])

<button type="{{ $type }}"
    {{ $attributes->merge([
        'class' => 'px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition'
    ]) }}>

    {{ $slot }}

</button>