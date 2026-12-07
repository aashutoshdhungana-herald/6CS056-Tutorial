const modal = document.getElementById("task-modal");
const modalTitle = modal.querySelector(".modal-header h2");
const modalBody = modal.querySelector(".modal-body");
async function openDeleteConfirmation(button) {
    modal.classList.add("open");
    modalTitle.textContent = "Confirm Delete!";
    modalBody.innerHTML = "Loading...";

    const id = button.dataset.id;
    try {
        const response = await fetch(`/tasks/${id}/delete`);
        if (!response.ok) throw new Error();
        const deleteForm = await response.text();
        modalBody.innerHTML = deleteForm;
    } catch (err) {
        modalBody.innerHTML = "Could not load UI";
        setTimeout(() => {
            modal.classList.remove("open");
        }, 1000);
    }
}

document.addEventListener("click", (e) => {
    if (
        e.target === modal ||
        e.target.closest([".modal-close", "[data-modal-close]"])
    ) {
        modal.classList.remove("open");
    }
});

async function confirmDelete(button) {
    button.disabled = true;
    button.innerText = "Deleting...";
    const id = button.dataset.id;

    const csrf_token = document
        .querySelector('meta[name="csrf_token"]')
        ?.getAttribute("content");
    try {
        const response = await fetch(`/tasks/${id}`, {
            method: "delete",
            headers: {
                "X-Requested-With": "XMLHttpRequest",
                "X-CSRF-TOKEN": csrf_token,
            },
        });

        if (!response.ok) throw new Error();

        modalBody.innerHTML = "Deleted Successfully!";

        setTimeout(() => {
            modal.classList.remove("open");
            document
                .querySelector(`tbody button[data-id="${id}"]`)
                ?.closest("tr")
                .remove();
        }, 1000);
    } catch (err) {
        console.log("Error", err);
        //
    } finally {
        button.disabled = false;
        button.innerText = "Yes! Delete";
    }
}

const searchInput = document.getElementById("task-search");
let controller = null;
let searchTimeoutId;

searchInput.addEventListener("input", () => {
    clearTimeout(searchTimeoutId);
    searchTimeoutId = setTimeout(searchTasks, 300);
});

async function searchTasks() {
    if (controller) controller.abort();
    controller = new AbortController();

    const searchTerm = searchInput.value;

    const params = new URLSearchParams({
        search: searchTerm,
    });

    try {
        const response = await fetch(`/tasks/search?${params}`, {
            signal: controller.signal,
        });

        if (!response.ok) throw new Error("Failed to load tasks");

        const tasks = await response.json();
        renderTable(tasks);
    } catch (err) {
        console.log("Error occurred");
    }
}

function renderTable(tasks) {
    const tbody = document.querySelector("table tbody");
    tbody.innerHTML = "";

    // Empty state
    if (tasks.length === 0) {
        tbody.innerHTML = `
           <tr>
               <td colspan="4">
                   <div class="empty-state">
                       <h3>No tasks found</h3>
                       <p>Try a different search term.</p>
                   </div>
               </td>
           </tr>
       `;
        return;
    }

    tasks.forEach((task) => {
        const statusLabel = formatStatus(task.status);
        const dueDate = task.due_date ? formatDate(task.due_date) : "Not set";

        const row = document.createElement("tr");
        row.innerHTML = `
           <td><strong>${escapeHtml(task.title)}</strong></td>
           <td>
               <span class="badge badge-${escapeHtml(task.status)}">
                   ${escapeHtml(statusLabel)}
               </span>
           </td>
           <td>${dueDate}</td>
           <td>
               <div class="actions">
                   <a href="/tasks/${task.id}" class="btn btn-outline">View</a>
                   <a href="/tasks/${task.id}/edit" class="btn btn-secondary">Edit</a>
                   <button class="btn btn-danger" data-id="${task.id}" onclick="openDeleteConfirmation(this)">
                       Delete
                   </button>
               </div>
           </td>
       `;
        tbody.appendChild(row);
    });
}

// "in_progress" -> "In progress" (matches ucfirst(str_replace('_', ' ', ...)))
function formatStatus(status) {
    const text = status.replace(/_/g, " ");
    return text.charAt(0).toUpperCase() + text.slice(1);
}

// "2026-11-30" -> "Nov 30, 2026" (matches format('M d, Y'))
function formatDate(dateString) {
    return new Date(dateString).toLocaleDateString("en-US", {
        month: "short",
        day: "2-digit",
        year: "numeric",
    });
}

// Prevent XSS, since task titles are user-provided
function escapeHtml(value) {
    const div = document.createElement("div");
    div.textContent = value ?? "";
    return div.innerHTML;
}
