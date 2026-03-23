<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Тест: Получение списка всех задач
     */
    public function test_can_get_all_tasks()
    {
        Task::factory()->count(3)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'title', 'description', 'status', 'created_at', 'updated_at']
                ]
            ])
            ->assertJsonCount(3, 'data');
    }

    /**
     * Тест: Создание новой задачи
     */
    public function test_can_create_task()
    {
        $taskData = [
            'title' => 'Тестовая задача',
            'description' => 'Описание тестовой задачи',
            'status' => 'pending'
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Задача успешно создана',
                'data' => [
                    'title' => 'Тестовая задача',
                    'description' => 'Описание тестовой задачи',
                    'status' => 'pending'
                ]
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'Тестовая задача',
            'description' => 'Описание тестовой задачи',
            'status' => 'pending'
        ]);
    }

    /**
     * Тест: Валидация при создании задачи (title обязателен)
     */
    public function test_title_is_required_for_creating_task()
    {
        $taskData = [
            'description' => 'Описание без заголовка',
            'status' => 'pending'
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    /**
     * Тест: Валидация статуса задачи
     */
    public function test_status_must_be_valid()
    {
        $taskData = [
            'title' => 'Тестовая задача',
            'description' => 'Описание',
            'status' => 'invalid_status'
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }

    /**
     * Тест: Получение одной задачи
     */
    public function test_can_get_single_task()
    {
        $task = Task::factory()->create();

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $task->id,
                    'title' => $task->title,
                    'description' => $task->description,
                    'status' => $task->status
                ]
            ]);
    }

    /**
     * Тест: Получение несуществующей задачи
     */
    public function test_cannot_get_nonexistent_task()
    {
        $response = $this->getJson('/api/tasks/999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Задача не найдена'
            ]);
    }

    /**
     * Тест: Обновление задачи
     */
    public function test_can_update_task()
    {
        $task = Task::factory()->create([
            'status' => 'pending'
        ]);

        $updateData = [
            'title' => 'Обновленный заголовок',
            'description' => 'Обновленное описание',
            'status' => 'completed'
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Задача успешно обновлена',
                'data' => [
                    'id' => $task->id,
                    'title' => 'Обновленный заголовок',
                    'description' => 'Обновленное описание',
                    'status' => 'completed'
                ]
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Обновленный заголовок',
            'description' => 'Обновленное описание',
            'status' => 'completed'
        ]);
    }

    /**
     * Тест: Частичное обновление задачи (только статус)
     */
    public function test_can_partially_update_task()
    {
        $task = Task::factory()->create([
            'title' => 'Оригинальный заголовок',
            'description' => 'Оригинальное описание',
            'status' => 'pending'
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'status' => 'completed'
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $task->id,
                    'title' => 'Оригинальный заголовок',
                    'description' => 'Оригинальное описание',
                    'status' => 'completed'
                ]
            ]);
    }

    /**
     * Тест: Обновление несуществующей задачи
     */
    public function test_cannot_update_nonexistent_task()
    {
        $response = $this->putJson('/api/tasks/999', [
            'status' => 'completed'
        ]);

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Задача не найдена'
            ]);
    }

    /**
     * Тест: Удаление задачи
     */
    public function test_can_delete_task()
    {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Задача успешно удалена'
            ]);

        $this->assertDatabaseMissing('tasks', [
            'id' => $task->id
        ]);
    }

    /**
     * Тест: Удаление несуществующей задачи
     */
    public function test_cannot_delete_nonexistent_task()
    {
        $response = $this->deleteJson('/api/tasks/999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Задача не найдена'
            ]);
    }

    /**
     * Тест: Получение пустого списка задач
     */
    public function test_get_empty_tasks_list()
    {
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => []
            ])
            ->assertJsonCount(0, 'data');
    }

    /**
     * Тест: Создание задачи с максимальной длиной заголовка
     */
    public function test_can_create_task_with_max_title_length()
    {
        $longTitle = str_repeat('A', 255);
        
        $response = $this->postJson('/api/tasks', [
            'title' => $longTitle,
            'description' => 'Описание',
            'status' => 'pending'
        ]);

        $response->assertStatus(201);
        $this->assertDatabaseHas('tasks', ['title' => $longTitle]);
    }

    /**
     * Тест: Валидация длины заголовка
     */
    public function test_title_cannot_exceed_max_length()
    {
        $tooLongTitle = str_repeat('A', 256);
        
        $response = $this->postJson('/api/tasks', [
            'title' => $tooLongTitle,
            'description' => 'Описание',
            'status' => 'pending'
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    /**
     * Тест: Создание задачи с пустым описанием
     */
    public function test_can_create_task_with_empty_description()
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Задача без описания',
            'status' => 'pending'
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'title' => 'Задача без описания',
                    'description' => null,
                    'status' => 'pending'
                ]
            ]);
    }

    /**
     * Тест: Статус по умолчанию при создании
     */
    public function test_task_has_default_status()
    {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Задача без статуса',
            'description' => 'Описание'
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'title' => 'Задача без статуса',
                    'status' => 'pending'
                ]
            ]);
    }

    /**
     * Тест: Проверка всех статусов задачи
     */
    public function test_all_status_values_are_valid()
    {
        $statuses = ['pending', 'in_progress', 'completed'];
        
        foreach ($statuses as $status) {
            $response = $this->postJson('/api/tasks', [
                'title' => "Задача со статусом {$status}",
                'status' => $status
            ]);
            
            $response->assertStatus(201);
            $this->assertDatabaseHas('tasks', [
                'title' => "Задача со статусом {$status}",
                'status' => $status
            ]);
        }
    }
}
