<?php

namespace App\Services;

use App\Models\Task;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Log;
use Exception;

class TaskService
{
    /**
     * Lista todas as tarefas com paginação
     *
     * @param int $perPage
     * @return LengthAwarePaginator
     * @throws Exception
     */
    public function list(int $perPage = 15): LengthAwarePaginator
    {
        try {
            return Task::orderBy('created_at', 'desc')
                ->paginate($perPage);
        } catch (Exception $e) {
            Log::error('Erro ao listar tarefas: ' . $e->getMessage());
            throw new Exception('Erro ao listar tarefas', 500, $e);
        }
    }

    /**
     * Cria uma nova tarefa
     *
     * @param array $data
     * @return Task
     * @throws Exception
     */
    public function create(array $data): Task
    {
        try {
            return Task::create($data);
        } catch (Exception $e) {
            Log::error('Erro ao criar tarefa: ' . $e->getMessage());
            throw new Exception('Erro ao criar tarefa', 500, $e);
        }
    }

    /**
     * Atualiza uma tarefa existente
     *
     * @param Task $task
     * @param array $data
     * @return Task
     * @throws Exception
     */
    public function update(Task $task, array $data): Task
    {
        try {
            $task->update($data);
            return $task->fresh();
        } catch (Exception $e) {
            Log::error('Erro ao atualizar tarefa: ' . $e->getMessage());
            throw new Exception('Erro ao atualizar tarefa', 500, $e);
        }
    }

    /**
     * Busca uma tarefa por ID
     *
     * @param int $id
     * @return Task
     * @throws ModelNotFoundException
     */
    public function findOrFail(int $id): Task
    {
        return Task::findOrFail($id);
    }
}
