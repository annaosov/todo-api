<?php

namespace Tests\Unit;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест: Создание задачи через модель
     */
    public function test_can_create_task_via_model()
    {
        $task = Task::create([
            'title' => 'Тестовая задача',
            'description' => 'Описание',
            'status' => 'pending'
        ]);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals('Тестовая задача', $task->title);
        $this->assertEquals('Описание', $task->description);
        $this->assertEquals('pending', $task->status);
        $this->assertNotNull($task->created_at);
    }

    /**
     * Тест: Заполняемые поля
     */
    public function test_fillable_fields()
    {
        $fillable = (new Task())->getFillable();
        
        $this->assertContains('title', $fillable);
        $this->assertContains('description', $fillable);
        $this->assertContains('status', $fillable);
    }

    /**
     * Тест: Кастинг полей
     */
    public function test_casts_are_correct()
    {
        $task = new Task();
        $casts = $task->getCasts();
        
        $this->assertArrayHasKey('status', $casts);
        $this->assertEquals('string', $casts['status']);
    }
}