@props([
'title',
'description' => null
])

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            {{ $title }}
        </h1>

        @if($description)
        <p class="text-gray-500 mt-1">
            {{ $description }}
        </p>
        @endif
    </div>

    <div>
        {{ $slot }}
    </div>

</div>