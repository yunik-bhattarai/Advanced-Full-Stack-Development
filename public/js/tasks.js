const modal = document.getElementById('task-modal');
const modalTitle = modal.querySelector('.modal-header h2');
const modalBody = modal.querySelector('.modal-body');
const searchInput = document.getElementById('search');
let searchController = null;
let searchTimeoutId = null;

searchInput.addEventListener('input', () => {
    clearTimeout(searchTimeoutId);
    searchTimeoutId = setTimeout(searchTasks, 300);
});

async function openDeleteModal(button) {
    const id = button.dataset.id;

    modalTitle.textContent = 'Confirm Deletion?';
    modalBody.innerHTML = '<p>Loading...</p>';
    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');

    try {
        const response = await fetch(`/tasks/${id}/delete`, {
            headers: {
                Accept: 'text/html',
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error(`Could not load content: ${response.status}`);
        }

        modalBody.innerHTML = await response.text();
    } catch (error) {
        console.error(error);
        modalBody.innerHTML = '<p>Failed to load content.</p>';
    }
}

async function confirmDelete(button) {
    const id = button.dataset.id;
    const form = document.getElementById('delete-confirmation');
    const token = form.querySelector('input[name="_token"]').value;

    button.disabled = true;
    button.textContent = 'Deleting...';

    try {
        const response = await fetch(`/tasks/${id}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
                'X-CSRF-TOKEN': token,
                'X-Requested-With': 'XMLHttpRequest',
            },
        });

        if (!response.ok) {
            throw new Error(`Request failed with status ${response.status}`);
        }

        document
            .querySelector(`tbody button[data-id="${id}"]`)
            ?.closest('tr')
            ?.remove();

        closeModal();
    } catch (error) {
        console.error(error);
        alert('Could not delete the task. Please try again.');
    } finally {
        button.disabled = false;
        button.textContent = 'Yes, Delete';
    }
}

function closeModal() {
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
}

document.addEventListener('click', (event) => {
    if (
        event.target.closest('.modal-close, [data-modal-close]')
        || event.target === modal
    ) {
        closeModal();
    }
});

async function searchTasks() {
    searchController?.abort();
    searchController = new AbortController();

    const params = new URLSearchParams({
        search: searchInput.value,
    });

    try {
        const response = await fetch(`/tasks?${params}`, {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            signal: searchController.signal,
        });

        if (!response.ok) {
            throw new Error(`Server responded with status ${response.status}`);
        }

        renderTable(await response.json());
    } catch (error) {
        if (error.name !== 'AbortError') {
            console.error(error);
            alert('Could not search tasks. Please try again.');
        }
    }
}

function renderTable(tasks) {
    const tbody = document.querySelector('table tbody');
    tbody.replaceChildren();

    if (tasks.length === 0) {
        const row = document.createElement('tr');
        const cell = document.createElement('td');
        const emptyState = document.createElement('div');
        const heading = document.createElement('h3');
        const message = document.createElement('p');

        cell.colSpan = 4;
        emptyState.className = 'empty-state';
        heading.textContent = 'No tasks found';
        message.textContent = 'Try a different search term.';
        emptyState.append(heading, message);
        cell.append(emptyState);
        row.append(cell);
        tbody.append(row);

        return;
    }

    tasks.forEach((task) => {
        const row = document.createElement('tr');
        const titleCell = document.createElement('td');
        const statusCell = document.createElement('td');
        const dueDateCell = document.createElement('td');
        const actionsCell = document.createElement('td');
        const actions = document.createElement('div');
        const title = document.createElement('strong');
        const status = document.createElement('span');
        const viewLink = document.createElement('a');

        title.textContent = task.title;
        titleCell.append(title);

        status.className = `badge badge-${task.status}`;
        status.textContent = task.status.replaceAll('_', ' ')
            .replace(/^./, (character) => character.toUpperCase());
        statusCell.append(status);

        dueDateCell.textContent = task.due_date;

        actions.className = 'actions';
        viewLink.className = 'btn btn-outline';
        viewLink.href = task.view_url;
        viewLink.textContent = 'View';
        actions.append(viewLink);

        if (task.can_manage) {
            const editLink = document.createElement('a');
            const deleteButton = document.createElement('button');

            editLink.className = 'btn btn-secondary';
            editLink.href = task.edit_url;
            editLink.textContent = 'Edit';

            deleteButton.type = 'button';
            deleteButton.className = 'btn btn-danger';
            deleteButton.dataset.id = task.id;
            deleteButton.textContent = 'Delete';
            deleteButton.addEventListener('click', () => openDeleteModal(deleteButton));

            actions.append(editLink, deleteButton);
        }

        if (task.owner_name) {
            const owner = document.createElement('small');
            owner.textContent = `Owner: ${task.owner_name}`;
            actions.append(owner);
        }

        actionsCell.append(actions);
        row.append(titleCell, statusCell, dueDateCell, actionsCell);
        tbody.append(row);
    });
}
