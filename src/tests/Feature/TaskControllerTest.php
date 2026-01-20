<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Criar usuário autenticado para os testes
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    /**
     * Testa se é possível listar tarefas
     */
    public function test_can_list_tasks(): void
    {
        Task::factory()->count(5)->create();

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'description',
                        'completed',
                        'created_at',
                        'updated_at',
                    ]
                ],
                'links',
                'meta'
            ]);
    }

    /**
     * Testa se a listagem de tarefas requer autenticação
     */
    public function test_list_tasks_requires_authentication(): void
    {
        // Não autenticar neste teste - fazer requisição sem token
        $this->app['auth']->forgetGuards();
        
        $response = $this->getJson('/api/tasks');

        $response->assertStatus(401);
    }

    /**
     * Testa se é possível criar uma tarefa
     */
    public function test_can_create_task(): void
    {
        $taskData = [
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'title',
                    'description',
                    'completed',
                    'created_at',
                    'updated_at',
                ]
            ])
            ->assertJson([
                'data' => [
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'completed' => false,
                ]
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => $taskData['title'],
            'description' => $taskData['description'],
            'completed' => false,
        ]);
    }

    /**
     * Testa validação ao criar tarefa sem título
     */
    public function test_cannot_create_task_without_title(): void
    {
        $taskData = [
            'description' => $this->faker->paragraph(),
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title']);
    }

    /**
     * Testa validação ao criar tarefa sem descrição
     */
    public function test_cannot_create_task_without_description(): void
    {
        $taskData = [
            'title' => $this->faker->sentence(),
        ];

        $response = $this->postJson('/api/tasks', $taskData);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['description']);
    }

    /**
     * Testa se é possível atualizar uma tarefa
     */
    public function test_can_update_task(): void
    {
        $task = Task::factory()->create();

        $updateData = [
            'title' => 'Título Atualizado',
            'description' => 'Descrição Atualizada',
            'completed' => true,
        ];

        $response = $this->putJson("/api/tasks/{$task->id}", $updateData);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $task->id,
                    'title' => $updateData['title'],
                    'description' => $updateData['description'],
                    'completed' => true,
                ]
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => $updateData['title'],
            'description' => $updateData['description'],
            'completed' => true,
        ]);
    }

    /**
     * Testa se retorna 404 ao tentar atualizar tarefa inexistente
     */
    public function test_cannot_update_nonexistent_task(): void
    {
        $updateData = [
            'title' => 'Título Atualizado',
        ];

        $response = $this->putJson('/api/tasks/999', $updateData);

        $response->assertStatus(404);
    }

    /**
     * Testa paginação na listagem de tarefas
     */
    public function test_tasks_list_supports_pagination(): void
    {
        Task::factory()->count(25)->create();

        $response = $this->getJson('/api/tasks?per_page=10');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'links',
                'meta' => [
                    'current_page',
                    'per_page',
                    'total',
                ]
            ])
            ->assertJson([
                'meta' => [
                    'per_page' => 10,
                    'total' => 25,
                ]
            ]);
    }
}
