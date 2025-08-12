<?php

namespace App\Interface\IRepository\ITask;

use App\Models\Task;

interface ITaskRepository
{
    public function findByTitle(string $title): ?Task;
    public function create(array $data): bool;
    public function update(string $id, array $data): bool;
    public function getAll();
}
