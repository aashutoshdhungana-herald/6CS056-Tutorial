@props([
'id' => 'search',
'placeholder' => 'Search...'
])

<input
    type="text"
    id="{{ $id }}"
    placeholder="{{ $placeholder }}"
    value="{{ request('search') }}"
    class="w-full border border-gray-300 rounded-md px-4 py-2 mb-4 focus:outline-none focus:ring-2 focus:ring-blue-500">