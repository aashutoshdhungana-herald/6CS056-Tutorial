<form id="delete-confirmation" method="POST" data-mode="delete">
    <p>Are you sure you want to delete this task?</p>

    <div>Task</div>
    <div>{{ $task->title }}</div>

    <p>This action cannot be undone.</p>

    <div>
        <button id="delete-button" data-id="{{$task->id}}" type="button" onclick="confirmDelete(this)">Yes, Delete</button>

        <button type="button" data-modal-close>Cancel</button>
    </div>

</form>