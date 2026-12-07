{{-- Usage: <x-search-bar id="search" placeholder="Search tasks..." /> --}}
@props(['id' => 'search', 'placeholder' => 'Search...'])

<input type="text" id="{{ $id }}"
    placeholder="{{ $placeholder }}" value="{{ request('search') }}">