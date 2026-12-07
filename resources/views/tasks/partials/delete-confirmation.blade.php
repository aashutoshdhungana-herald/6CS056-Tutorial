<form
    id="delete-confirmation"
    method="POST"
    data-mode="delete"
    class="space-y-5">

    <p class="text-sm text-gray-600">
        Are you sure you want to delete this task?
    </p>

    <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
        <div class="mb-1 text-xs font-medium uppercase tracking-wide text-gray-500">
            Task
        </div>

        <div class="font-semibold text-gray-900">
            {{ $task->title }}
        </div>
    </div>

    <p class="text-sm text-red-600">
        This action cannot be undone.
    </p>

    <div class="flex justify-end gap-3 border-t border-gray-200 pt-4">

        <x-button
            type="button"
            id="delete-button"
            data-id="{{ $task->id }}"
            onclick="confirmDelete(this)"
            class="bg-red-600 hover:bg-red-700
                   focus:outline-none focus:ring-2
                   focus:ring-red-500 focus:ring-offset-2
                   disabled:cursor-not-allowed disabled:opacity-50">
            Yes, Delete
        </x-button>

        <x-button
            type="button"
            data-modal-close
            class="border border-gray-300 bg-white text-gray-700!
                   hover:bg-gray-100
                   focus:outline-none focus:ring-2
                   focus:ring-gray-400 focus:ring-offset-2">
            Cancel
        </x-button>

    </div>
</form>