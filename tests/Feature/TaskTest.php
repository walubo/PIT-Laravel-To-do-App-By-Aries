<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_tasks(): void
    {
        Task::create(['name' => 'Test Task']);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Test Task');
    }

    public function test_can_create_task(): void
    {
        $response = $this->post('/tasks', [
            'name' => 'New Task',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('tasks', ['name' => 'New Task']);
    }

    public function test_can_edit_task(): void
    {
        $task = Task::create(['name' => 'Old Name']);

        $response = $this->get("/tasks/{$task->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Old Name');
    }

    public function test_can_update_task(): void
    {
        $task = Task::create(['name' => 'Old Name']);

        $response = $this->patch("/tasks/{$task->id}", [
            'name' => 'Updated Name',
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('tasks', ['name' => 'Updated Name']);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::create(['name' => 'To be deleted']);

        $response = $this->delete("/tasks/{$task->id}");

        $response->assertRedirect('/');
        $this->assertDatabaseMissing('tasks', ['name' => 'To be deleted']);
    }

    public function test_task_name_is_required(): void
    {
        $response = $this->post('/tasks', [
            'name' => '',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_task_name_cannot_exceed_50_characters(): void
    {
        $response = $this->post('/tasks', [
            'name' => str_repeat('a', 51),
        ]);

        $response->assertSessionHasErrors('name');
    }
}
