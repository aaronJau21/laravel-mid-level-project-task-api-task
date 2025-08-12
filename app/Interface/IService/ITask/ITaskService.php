<?php

namespace App\Interface\IService\ITask;

use App\Http\Requests\Task\CreateTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use Illuminate\Http\JsonResponse;

interface ITaskService
{
    public function create(CreateTaskRequest $request): JsonResponse;
    public function update(string $id, UpdateTaskRequest $data): JsonResponse;
    public function getAll(): JsonResponse;
}
