@props([
'title',
'description' => null
])

<div>
    <div>
        <h1>{{ $title }}</h1>

        @if($description)
        <p>{{ $description }}</p>
        @endif
    </div>

    <div>
        {{$slot}}
    </div>
</div>