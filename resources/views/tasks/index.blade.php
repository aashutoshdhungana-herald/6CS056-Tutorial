<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
    <x-alert>
        {{ session('success') }}
    </x-alert>
    @endif

    <div>
        <x-searchbar id="task-search" />
        <div>
            <table>

                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($tasks as $task)

                    <tr>
                        <td>
                            <strong>{{ $task->title }}</strong>
                        </td>

                        <td>
                            <span>
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </td>

                        <td>
                            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
                        </td>

                        <td>
                            <div>

                                <a href="{{ route('tasks.show', $task) }}">
                                    View
                                </a>

                                <a href="{{ route('tasks.edit', $task) }}">
                                    Edit
                                </a>
                                <button data-id="{{$task->id}}" onclick="openDeleteConfirmation(this)">
                                    Delete
                                </button>

                            </div>
                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="4">
                            <div>
                                <h3>No tasks found</h3>
                                <p>Create your first task to get started.</p>
                            </div>
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
        <x-modal id="task-modal" />
    </div>
    @push("scripts")
    <script src="/js/tasks.js"></script>
    @endpush
</x-layouts.app>