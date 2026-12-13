<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_load_delete_confirmation(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $task = $user->tasks()->create([
            'title' => 'Delete me',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);

        $response = $this->actingAs($user)->get("/tasks/{$task->id}/delete");

        $response->assertOk();
        $response->assertViewIs('tasks.partials.delete-confirmation');
        $response->assertSee('Delete me');
    }

    public function test_other_user_cannot_load_delete_confirmation(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $task = $owner->tasks()->create([
            'title' => 'Private task',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);

        $response = $this->actingAs($otherUser)->get("/tasks/{$task->id}/delete");

        $response->assertForbidden();
    }

    public function test_ajax_delete_removes_owned_task_without_redirecting(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $task = $user->tasks()->create([
            'title' => 'Delete asynchronously',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);

        $response = $this
            ->actingAs($user)
            ->delete("/tasks/{$task->id}", [], [
                'X-Requested-With' => 'XMLHttpRequest',
            ]);

        $response->assertNoContent();
        $this->assertModelMissing($task);
    }

    public function test_ajax_search_returns_only_matching_tasks_owned_by_the_user(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $matchingTask = $user->tasks()->create([
            'title' => 'Write tutorial report',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);
        $user->tasks()->create([
            'title' => 'Prepare screenshots',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);
        $otherUser->tasks()->create([
            'title' => 'Write tutorial report',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);

        $response = $this
            ->actingAs($user)
            ->get('/tasks?search=Write', [
                'X-Requested-With' => 'XMLHttpRequest',
            ]);

        $response->assertOk();
        $response->assertJsonCount(1);
        $response->assertJsonPath('0.id', $matchingTask->id);
        $response->assertJsonPath('0.title', 'Write tutorial report');
    }
}
