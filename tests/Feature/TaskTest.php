<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест: Страница задач
     */
    public function test_tasks_page_returns_successful_response()
    {
        $response = $this->get('/api/tasks');
        $response->assertStatus(200);
    }

    /**
     * Тест: Создание задачи через фабрику
     */
    public function test_task_factory_works()
    {
        $task = Task::factory()->create();
        
        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => $task->title
        ]);
    }

    /**
     * Тест: Создание нескольких задач через фабрику
     */
    public function test_can_create_multiple_tasks()
    {
        $tasks = Task::factory()->count(5)->create();
        
        $this->assertEquals(5, Task::count());
    }

    /**
     * Тест: Обновление задачи через модель
     */
    public function test_can_update_task_via_model()
    {
        $task = Task::factory()->create([
            'status' => 'pending'
        ]);
        
        $task->update(['status' => 'completed']);
        
        $this->assertEquals('completed', $task->fresh()->status);
    }

    /**
     * Тест: Удаление задачи через модель
     */
    public function test_can_delete_task_via_model()
    {
        $task = Task::factory()->create();
        $taskId = $task->id;
        
        $task->delete();
        
        $this->assertDatabaseMissing('tasks', ['id' => $taskId]);
    }
}
