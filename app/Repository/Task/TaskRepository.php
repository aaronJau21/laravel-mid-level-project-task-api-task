<?php

namespace App\Repository\Task;

use App\Models\Task;
use Illuminate\Support\Str;
use App\Interface\IRepository\ITask\ITaskRepository;

class TaskRepository implements ITaskRepository
{

    public function findByTitle(string $title): ?Task
    {
        return Task::where('title', $title)->first();
    }
    public function create(array $data): bool
    {
        $task = new Task();
        $task->uuid = Str::uuid();
        $task->proyecto_uuid = $data['proyecto_uuid'];
        $task->title = $data['title'];
        $task->description = $data['description'] ?? null;
        $task->status = $data['status'];
        $task->priority = $data['priority'];
        $task->due_date = $data['due_date'];

        return $task->save();
    }

    public function update(string $id, array $data): bool
    {
        $task = Task::where('uuid', $id)->first();
        if (!$task) {
            return false;
        }

        $task->title = $data['title'] ?? $task->title;
        $task->description = $data['description'] ?? $task->description;
        $task->status = $data['status'] ?? $task->status;
        $task->priority = $data['priority'] ?? $task->priority;
        $task->due_date = $data['due_date'] ?? $task->due_date;
        return $task->save();
    }

    public function getAll()
    {
        return Task::all();
    }
}
