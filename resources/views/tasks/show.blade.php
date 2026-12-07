<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">
        <a href="{{ route('tasks.edit', $task) }}">
            Edit Task
        </a>
    </x-page-header>

    <div>

        <h2>{{ $task->title }}</h2>

        <div>Description</div>

        <div>
            {{ $task->description ?? 'No description provided.' }}
        </div>

        <div>Status</div>

        <div>
            <span>
                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
            </span>
        </div>

        <div>Due Date</div>

        <div>
            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </div>

        <div>Created At</div>

        <div>
            {{ $task->created_at->format('M d, Y H:i') }}
        </div>

        <a href="{{ route('tasks.index') }}">
            Back to Tasks
        </a>

    </div>

</x-layouts.app>