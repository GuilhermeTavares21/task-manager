<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskResource;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Services\TaskService;
use App\Exceptions\TaskNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Exception;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $taskService
    ) {}

    /**
     * Lista todas as tarefas com paginação
     * GET /api/tasks
     */
    public function index(): JsonResponse
    {
        try {
            $perPage = request()->get('per_page', 15);
            $tasks = $this->taskService->list($perPage);
            
            return TaskResource::collection($tasks)->response();
        } catch (Exception $e) {
            return $this->handleException($e, 'Erro ao listar tarefas');
        }
    }

    /**
     * Cria uma nova tarefa
     * POST /api/tasks
     */
    public function store(StoreTaskRequest $request): JsonResponse
    {
        try {
            $task = $this->taskService->create($request->validated());
            
            return (new TaskResource($task))
                ->response()
                ->setStatusCode(Response::HTTP_CREATED);
        } catch (Exception $e) {
            return $this->handleException($e, 'Erro ao criar tarefa');
        }
    }

    /**
     * Atualiza uma tarefa existente
     * PUT /api/tasks/{task}
     */
    public function update(UpdateTaskRequest $request, \App\Models\Task $task): JsonResponse
    {
        try {
            $task = $this->taskService->update($task, $request->validated());
            
            return (new TaskResource($task))->response();
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'message' => 'Tarefa não encontrada'
            ], Response::HTTP_NOT_FOUND);
        } catch (Exception $e) {
            return $this->handleException($e, 'Erro ao atualizar tarefa');
        }
    }

    /**
     * Trata exceções e retorna resposta JSON adequada
     *
     * @param Exception $e
     * @param string $defaultMessage
     * @return JsonResponse
     */
    private function handleException(Exception $e, string $defaultMessage): JsonResponse
    {
        $code = $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR;
        
        if ($code >= 400 && $code < 600) {
            return response()->json([
                'message' => $e->getMessage() ?: $defaultMessage,
                'error' => config('app.debug') ? $e->getMessage() : null
            ], $code);
        }

        return response()->json([
            'message' => $defaultMessage,
            'error' => config('app.debug') ? $e->getMessage() : 'Erro interno do servidor'
        ], Response::HTTP_INTERNAL_SERVER_ERROR);
    }
}
