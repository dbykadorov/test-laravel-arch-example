<?php

namespace App\Application\Projects;

use App\Domain\Projects\ProjectRepositoryInterface;
use App\Application\Tasks\TaskResponse;
use App\Domain\Tasks\TaskRepositoryInterface;

final class ListProjectsService
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projects,
        private readonly TaskRepositoryInterface $tasks,
    ) {
    }

    /**
     * @return ProjectResponse[]
     */
    public function handle(): array
    {
        $projects = $this->projects->all();

        return array_map(function ($project) {
            $tasks = array_map(
                fn ($task) => TaskResponse::fromTask($task),
                $this->tasks->forProject($project->id())
            );

            return ProjectResponse::fromProject($project, $tasks);
        }, $projects);
    }
}
