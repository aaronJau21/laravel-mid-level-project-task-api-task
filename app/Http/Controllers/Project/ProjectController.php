<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Http\Requests\Project\CreateProjectRequest;
use App\Http\Requests\Project\UpdateProjectRequest;
use App\Interface\IService\IProject\IProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(public IProjectService $iProjectService) {}

    public function create(CreateProjectRequest $request)
    {
        return $this->iProjectService->create($request);
    }

    public function update(string $uuid, UpdateProjectRequest $request)
    {
        return $this->iProjectService->update($uuid, $request);
    }

    public function all()
    {
        return $this->iProjectService->all();
    }

    public function findById(string $id)
    {
        return $this->iProjectService->findById($id);
    }
}
