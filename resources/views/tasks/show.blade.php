<x-layouts.app title="Task Details">

    <x-page-header
        title="Task Details"
        description="View information about this task">
        <a href="{{ route('tasks.edit', $task) }}">
            Edit Task
        </a>
    </x-page-header>

    <div class="bg-white rounded-lg shadow-sm p-6 max-w-3xl">

        <h2 class="text-xl font-bold text-gray-900 mb-6">
            {{ $task->title }}
        </h2>

        <div class="space-y-5">

            <div>
                <div class="text-sm text-gray-500 mb-1">
                    Description
                </div>

                <div class="text-gray-800">
                    {{ $task->description ?? 'No description provided.' }}
                </div>
            </div>

            <div>
                <div class="text-sm text-gray-500 mb-1">
                    Status
                </div>

                <span class="inline-block px-3 py-1 text-sm rounded-full bg-blue-100 text-blue-800">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>
            </div>

            <div>
                <div class="text-sm text-gray-500 mb-1">
                    Due Date
                </div>

                {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
            </div>

            <div>
                <div class="text-sm text-gray-500 mb-1">
                    Created At
                </div>

                {{ $task->created_at->format('M d, Y H:i') }}
            </div>

        </div>

    </div>

</x-layouts.app>