<?php

namespace App\Interface\IRepository\IProject;

use App\Models\Proyecto;

interface IProjectRepository
{
    public function findByName(string $name): ?Proyecto;
    public function create(array $data): bool;
    public function update(string $id, array $data): bool;
    public function all();
    public function findById(string $id): ?Proyecto;
}
