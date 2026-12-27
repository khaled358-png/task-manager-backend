<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_endpoint_returns_ok(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertOk()
            ->assertJson([
                'status' => 'ok',
                'database' => 'connected',
            ])
            ->assertJsonStructure(['status', 'database', 'timestamp']);
    }

    public function test_can_list_and_filter_tasks(): void
    {
        Task::factory()->create(['title' => 'First todo', 'status' => 'todo']);
        Task::factory()->create(['title' => 'Finished task', 'status' => 'done']);

        $this->getJson('/api/tasks')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/tasks?status=done')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Finished task');
    }

    public function test_can_create_a_task(): void
    {
        $payload = [
            'title' => 'Configure CI pipeline',
            'description' => 'Add lint, test, and build steps.',
            'priority' => 'high',
        ];

        $response = $this->postJson('/api/tasks', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Configure CI pipeline')
            ->assertJsonPath('data.status', 'todo')
            ->assertJsonPath('data.priority', 'high');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Configure CI pipeline',
            'status' => 'todo',
            'priority' => 'high',
        ]);
    }

    public function test_validates_task_creation(): void
    {
        $this->postJson('/api/tasks', ['status' => 'invalid'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['title', 'status']);
    }

    public function test_can_show_update_and_delete_a_task(): void
    {
        $task = Task::factory()->create(['status' => 'todo', 'title' => 'Initial title']);

        $this->getJson("/api/tasks/{$task->id}")
            ->assertOk()
            ->assertJsonPath('data.title', 'Initial title');

        $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated title',
            'status' => 'done',
        ])
            ->assertOk()
            ->assertJsonPath('data.title', 'Updated title')
            ->assertJsonPath('data.status', 'done');

        $this->deleteJson("/api/tasks/{$task->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
