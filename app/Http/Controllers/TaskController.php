<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = $request->user()->isAdmin()
            ? Task::query()
            : $request->user()->tasks();

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->string('search') . '%');
        }

        $tasks = $query->with('user')->latest()->get();

        if ($request->ajax()) {
            return response()->json($tasks->map(function (Task $task): array {
                return [
                    'id' => $task->id,
                    'title' => $task->title,
                    'status' => $task->status,
                    'due_date' => $task->due_date?->format('M d, Y') ?? 'Not set',
                    'owner_name' => $task->user?->name,
                    'can_manage' => Gate::allows('manage-task', $task),
                    'view_url' => route('tasks.show', $task),
                    'edit_url' => route('tasks.edit', $task),
                ];
            }));
        }

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        $request->user()->tasks()->create($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        if ($redirect = $this->denyRedirect($task)) {
            return $redirect;
        }

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        if ($redirect = $this->denyRedirect($task)) {
            return $redirect;
        }

        return view('tasks.edit', compact('task'));
    }

    /**
     * Show the delete confirmation for the resource.
     */
    public function delete(Task $task)
    {
        Gate::authorize('manage-task', $task);

        return view('tasks.partials.delete-confirmation', compact('task'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        if ($redirect = $this->denyRedirect($task)) {
            return $redirect;
        }

        $task->update($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Task $task)
    {
        if ($redirect = $this->denyRedirect($task)) {
            return $redirect;
        }

        $task->delete();

        if ($request->ajax()) {
            return response()->noContent();
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }

    private function denyRedirect(Task $task): ?RedirectResponse
    {
        $response = Gate::inspect('manage-task', $task);

        return $response->denied()
            ? redirect()->route('tasks.index')->with('error', $response->message())
            : null;
    }
}
