<?php

namespace App\Providers;

use App\Interface\IRepository\IProject\IProjectRepository;
use App\Interface\IRepository\ITask\ITaskRepository;
use App\Interface\IService\IProject\IProjectService;
use App\Interface\IService\ITask\ITaskService;
use App\Repository\Project\ProjectRepository;
use App\Repository\Task\TaskRepository;
use App\Service\Project\ProjectService;
use App\Service\Task\TaskService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(IProjectRepository::class, ProjectRepository::class);
        $this->app->bind(IProjectService::class, ProjectService::class);

        $this->app->bind(ITaskRepository::class, TaskRepository::class);
        $this->app->bind(ITaskService::class, TaskService::class);

        $this->app->register(\L5Swagger\L5SwaggerServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
