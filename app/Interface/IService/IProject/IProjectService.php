<?php

namespace App\Interface\IService\IProject;

use App\Http\Requests\Project\CreateProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use Illuminate\Http\JsonResponse;

interface IProjectService
{
    public function create(CreateProjectRequest $request): JsonResponse;
    public function update(string $id, UpdateProjectRequest $request): JsonResponse;
    public function all(): JsonResponse;
    public function findById(string $id): JsonResponse;
}
