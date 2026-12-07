<x-layouts.app title="Create Task">

    <x-page-header
        title="Create Task"
        description="Add a new task to your task manager" />

    <div>

        <form action="{{ route('tasks.store') }}" method="POST">

            @csrf

            <x-form.input
                label="Task Title"
                name="title" />

            <div>

                <label>Description</label>

                <textarea name="description">{{ old('description') }}</textarea>

                @error('description')
                <div>{{ $message }}</div>
                @enderror

            </div>

            <div>

                <label>Status</label>

                <select name="status">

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