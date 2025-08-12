<?php

namespace App\Service\Task;

use App\Http\Requests\Task\CreateTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Interface\IRepository\ITask\ITaskRepository;
use App\Interface\IService\ITask\ITaskService;
use Illuminate\Http\JsonResponse;

class TaskService implements ITaskService
{
    protected $taskRepository;
    public function __construct(ITaskRepository $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function create(CreateTaskRequest $request): JsonResponse
    {
        $data = $request->validated();
        $exist = $this->taskRepository->findByTitle($data['title']);
        if ($exist) {
            return response()->json(['message' => 'Task with this title already exists'], 409);
        }

        $task = $this->taskRepository->create($data);
        return response()->json($task, 201);
    }

    public function update(string $id, UpdateTaskRequest $data): JsonResponse
    {
        $task = $this->taskRepository->update($id, $data->validated());
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }

        return response()->json($task, 200);
    }

    public function getAll(): JsonResponse
    {
        $tasks = $this->taskRepository->getAll();
        return response()->json($tasks, 200);
    }
}
