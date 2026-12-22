<div data-task-id="{{ $task->id }}" class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm hover:shadow-md transition">

    <div class="flex justify-between items-start gap-3 mb-3">
        <h3 class="text-lg font-bold text-gray-800">
            {{ $task->title }}
        </h3>

        <span class="text-xs font-semibold px-3 py-1 rounded-full
            @if($task->status === 'completed')
                bg-green-100 text-green-700
            @elseif($task->status === 'in_progress')
                bg-blue-100 text-blue-700
            @else
                bg-yellow-100 text-yellow-700
            @endif">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>
    </div>

    <p class="text-gray-600 text-sm mb-4">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    <p class="text-sm text-gray-500 mb-4">
        <strong>Due date:</strong>
        {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
    </p>

    @can('view-all-tasks')
        <p class="text-sm text-gray-500 mb-4">
            <strong>Owner:</strong>
            {{ $task->user?->name ?? 'Unassigned' }}
        </p>
    @endcan

    <div class="flex flex-wrap gap-2 border-t border-gray-100 pt-4">

        <a href="{{ route('tasks.show', $task) }}"
            class="bg-gray-100 text-gray-700 px-3 py-2 rounded-lg text-sm hover:bg-gray-200">
            View
        </a>

        @can('manage-task', $task)
            <a href="{{ route('tasks.edit', $task) }}"
                class="bg-blue-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-blue-700">
                Edit
            </a>

            <button
                type="button"
                class="bg-red-600 text-white px-3 py-2 rounded-lg text-sm hover:bg-red-700"
                data-id="{{ $task->id }}"
                onclick="openDeleteModal(this)">
                Delete
            </button>
        @endcan

    </div>

</div>
