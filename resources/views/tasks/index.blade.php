<x-layouts.app title="All Tasks">

    <x-page-header
        title="All Tasks"
        description="Manage and track your tasks">
        <a href="{{ route('tasks.create') }}"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
            + Create Task
        </a>
    </x-page-header>

    @if(session('success'))
        <x-alert>
            {{ session('success') }}
        </x-alert>
    @endif

    @if(session('error'))
        <x-alert type="danger">
            {{ session('error') }}
        </x-alert>
    @endif

    <x-searchbar id="search" placeholder="Search tasks..." />

    @php
        $visibleTasks = $tasks->where('user_id', auth()->id());

        if (auth()->user()->can('view-all-tasks')) {
            $visibleTasks = $tasks;
        }
    @endphp

    @if($visibleTasks->isEmpty())

        <div class="bg-white border border-gray-200 rounded-xl p-10 text-center">
            <h3 class="text-xl font-bold text-gray-800 mb-2">
                No tasks found
            </h3>
            <p class="text-gray-500">
                Create your first task to get started.
            </p>
        </div>

    @else

        <div id="task-list"
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach($visibleTasks as $task)
                <x-task-card :task="$task" />
            @endforeach

        </div>

    @endif

    <x-modal id="task-modal" />

    @push('scripts')
        <script src="{{ asset('js/fetch-demo.js') }}"></script>
        <script src="{{ asset('js/tasks.js') }}"></script>
    @endpush

</x-layouts.app>