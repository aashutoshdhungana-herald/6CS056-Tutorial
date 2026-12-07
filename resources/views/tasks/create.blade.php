<x-layouts.app title="Create Task">

    <x-page-header
        title="Create Task"
        description="Add a new task to your task manager" />

    <div class="bg-white p-6 rounded-lg shadow-sm max-w-2xl">

        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            <x-form.input
                label="Task Title"
                name="title" />

            <div>

                <label>Description</label>

                <textarea
                    name="description"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description') }}</textarea>
                @error('description')
                <div>{{ $message }}</div>
                @enderror

            </div>

            <div>

                <label>Status</label>

                <select name="status"
                    class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="completed">Completed</option>

                </select>

                @error('status')
                <div>{{ $message }}</div>
                @enderror

            </div>

            <x-form.input
                label="Due Date"
                name="due_date"
                type="date" />

            <x-button type="submit">
                Save Task
            </x-button>

            <a href="{{ route('tasks.index') }}">
                Cancel
            </a>

        </form>

    </div>

</x-layouts.app>