<div class="flex h-full flex-col rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md">

    {{-- Task title --}}
    <div class="mb-3">
        <h3 class="text-lg font-semibold text-gray-900">
            {{ $task->title }}
        </h3>
    </div>

    {{-- Task description --}}
    <p class="mb-4 line-clamp-3 min-h-[3rem] text-sm leading-relaxed text-gray-600">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    {{-- Status and due date --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

        @php
        $statusClasses = match ($task->status) {
        'pending' => 'bg-yellow-100 text-yellow-800',
        'in_progress' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
        default => 'bg-gray-100 text-gray-800',
        };
        @endphp

        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusClasses }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>

        <span class="text-sm text-gray-500">
            Due:
            <span class="font-medium text-gray-700">
                {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
            </span>
        </span>

    </div>

    {{-- Actions --}}
    <div class="mt-auto flex items-center gap-2 border-t border-gray-100 pt-4">

        <a
            href="{{ route('tasks.show', $task) }}"
            class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
            View
        </a>

        <a
            href="{{ route('tasks.edit', $task) }}"
            class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Edit
        </a>

        <button
            type="button"
            data-id="{{ $task->id }}"
            onclick="openDeleteConfirmation(this)"
            class="ml-auto rounded-md bg-red-50 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-100">
            Delete
        </button>

    </div>

</div>