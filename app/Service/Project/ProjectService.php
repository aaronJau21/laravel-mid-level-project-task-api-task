<?php

namespace App\Service\Project;

use App\Http\Requests\Project\CreateProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Interface\IRepository\IProject\IProjectRepository;
use App\Interface\IService\IProject\IProjectService;
use Illuminate\Http\JsonResponse;

class ProjectService implements IProjectService
{
    protected $project;
    public function __construct(public IProjectRepository $iProject)
    {
        $this->project = $iProject;
    }

    public function create(CreateProjectRequest $request): JsonResponse
    {
        $dataa = $request->validated();
        $exiatProject = $this->project->findByName($dataa['name']);

        if ($exiatProject) {
            return response()->json(['message' => 'Project exists'], 404);
        }

        $project = $this->project->create($dataa);
        return response()->json($project, 201);
    }

    public function update(string $id, UpdateProjectRequest $request): JsonResponse
    {
        $data = $request->validated();
        $project = $this->project->update($id, $data);
        // return response()->json('hola');

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        return response()->json($project, 200);
    }

    public function all(): JsonResponse
    {
        $projects = $this->project->all();
        return response()->json($projects, 200);
    }

    public function findById(string $id): JsonResponse
    {
        $project = $this->project->findById($id);

        if (!$project) {
            return response()->json(['message' => 'Project not found'], 404);
        }

        return response()->json($project, 200);
    }
}
