<?php

namespace App\Repository\Project;

use App\Models\Proyecto;
use Illuminate\Support\Str;
use App\Interface\IRepository\IProject\IProjectRepository;

class ProjectRepository implements IProjectRepository
{
    public function findByName(string $name): ?Proyecto
    {
        $project = Proyecto::where('name', $name)->first();

        return $project;
    }
    public function create(array $data): bool
    {
        $project = new Proyecto();
        $project->uuid = Str::uuid();
        $project->name = $data['name'];
        $project->description = $data['description'] ?? null;
        $project->status = $data['status'];

        return $project->save();
    }

    public function update(string $uuid, array $data): bool
    {
        $project = Proyecto::where('uuid', $uuid)->first();
        if (!$project) {
            return false;
        }
        // return true;
        // $project->uuid = $project->uuid;
        $project->name = $data['name'] ?? $project->name;
        $project->description = $data['description'] ?? $project->description;
        $project->status = $data['status'] ?? $project->status;

        return $project->save();
    }

    public function all()
    {
        return Proyecto::with('tasks')->get();
    }

    public function findById(string $id): ?Proyecto
    {
        return Proyecto::with('tasks')->where('uuid', $id)->first();
    }
}
