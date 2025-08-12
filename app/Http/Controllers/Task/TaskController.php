<?php

namespace App\Http\Controllers\Task;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\CreateTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Interface\IService\ITask\ITaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(ITaskService $taskService)
    {
        $this->taskService = $taskService;
    }



    public function create(CreateTaskRequest $request)
    {
        return $this->taskService->create($request);
    }

    public function update(string $id, UpdateTaskRequest $data)
    {
        return $this->taskService->update($id, $data);
    }

    public function getAll()
    {
        return $this->taskService->getAll();
    }
}
