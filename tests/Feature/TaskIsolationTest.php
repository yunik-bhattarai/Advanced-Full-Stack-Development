<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_task_list_ui_shows_only_the_signed_in_users_tasks(): void
    {
        $userA = User::factory()->create(['role' => 'admin']);
        $userB = User::factory()->create(['role' => 'user']);

        $taskA = $userA->tasks()->create([
            'title' => 'Task for A',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);

        $taskB = $userB->tasks()->create([
            'title' => 'Task for B',
            'description' => null,
            'status' => 'pending',
            'due_date' => null,
        ]);

        $response = $this->actingAs($userA)->get('/tasks');

        $response->assertOk();
        $response->assertSee($taskA->title);
        $response->assertDontSee($taskB->title);
    }
}
