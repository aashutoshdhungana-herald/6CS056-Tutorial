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

        {{-- Search --}}
        <x-searchbar id="task-search" />

        {{-- Task cards grid --}}
        <div
            id="tasks-grid"
            class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">

            @forelse($tasks as $task)

            <x-task-card :task="$task" />

            @empty

            <div class="col-span-full rounded-lg border border-dashed border-gray-300 p-10 text-center">
                <h3 class="text-lg font-semibold text-gray-800">
                    No tasks found
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Create your first task to get started.
                </p>
            </div>

            @endforelse

        </div>

        {{-- Delete confirmation modal --}}
        <x-modal id="task-modal" />

    </div>

    @push("scripts")
    <script src="/js/tasks.js"></script>
    @endpush

</x-layouts.app>