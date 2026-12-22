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

        document.querySelector(`[data-task-id="${id}"]`)?.remove();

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

        renderCards(await response.json());
    } catch (error) {
        if (error.name !== 'AbortError') {
            console.error(error);
            alert('Could not search tasks. Please try again.');
        }
    }
}

function renderCards(tasks) {
    const container = document.getElementById('task-list');

    if (!container) {
        return;
    }

    container.replaceChildren();

    if (tasks.length === 0) {
        const emptyState = document.createElement('div');
        const heading = document.createElement('h3');
        const message = document.createElement('p');

        emptyState.className = 'bg-white border border-gray-200 rounded-xl p-10 text-center';
        heading.className = 'text-xl font-bold text-gray-800 mb-2';
        heading.textContent = 'No tasks found';

        message.className = 'text-gray-500';
        message.textContent = 'Try a different search term.';

        emptyState.append(heading, message);
        container.append(emptyState);

        return;
    }

    tasks.forEach((task) => {
        const card = document.createElement('div');
        const header = document.createElement('div');
        const title = document.createElement('h3');
        const status = document.createElement('span');
        const description = document.createElement('p');
        const dueDate = document.createElement('p');
        const actions = document.createElement('div');
        const viewLink = document.createElement('a');

        card.dataset.taskId = task.id;
        card.className = 'bg-white rounded-xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition';

        header.className = 'flex justify-between items-start gap-3 mb-3';

        title.className = 'text-lg font-bold text-gray-800';
        title.textContent = task.title;

        status.className = `text-xs font-semibold px-3 py-1 rounded-full ${
            task.status === 'completed'
                ? 'bg-green-100 text-green-700'
                : task.status === 'in_progress'
                    ? 'bg-blue-100 text-blue-700'
                    : 'bg-yellow-100 text-yellow-700'
        }`;

        status.textContent = task.status.replaceAll('_', ' ')
            .replace(/^./, (character) => character.toUpperCase());

        description.className = 'text-gray-600 text-sm mb-4';
        description.textContent = task.description || 'No description provided.';

        dueDate.className = 'text-sm text-gray-500 mb-4';
        dueDate.textContent = `Due date: ${task.due_date || 'Not set'}`;

        actions.className = 'flex flex-wrap gap-2 border-t border-gray-100 pt-4';

        viewLink.href = task.view_url;
        viewLink.className = 'bg-gray-100 text-gray-700 px-3 py-2 rounded-lg text-sm hover:bg-gray-200';
        viewLink.textContent = 'View';

        header.append(title, status);
        actions.append(viewLink);

        if (task.can_manage) {
            const editLink = document.createElement('a');
            const deleteButton = document.createElement('button');

            editLink.href = task.edit_url;
            editLink.className = 'bg-blue-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-blue-700';
            editLink.textContent = 'Edit';

            deleteButton.type = 'button';
            deleteButton.className = 'bg-red-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-red-700';
            deleteButton.dataset.id = task.id;
            deleteButton.textContent = 'Delete';
            deleteButton.addEventListener('click', () => openDeleteModal(deleteButton));

            actions.append(editLink, deleteButton);
        }

        if (task.owner_name) {
            const owner = document.createElement('p');
            owner.className = 'text-sm text-gray-500 mb-4';
            owner.textContent = `Owner: ${task.owner_name}`;
            card.append(header, description, dueDate, owner, actions);
        } else {
            card.append(header, description, dueDate, actions);
        }

        container.append(card);
    });
}
