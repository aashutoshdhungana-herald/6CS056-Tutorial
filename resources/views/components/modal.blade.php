@props(['id' => 'modal', 'title' => ''])

<div id="{{ $id }}">
    <div>

        <div>
            <h2>{{ $title }}</h2>
            <button type="button">&times;</button>
        </div>

        {{-- The partial view from the controller is loaded in here --}}
        <div></div>

    </div>
</div>