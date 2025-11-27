<?php

namespace App\Application\Projects;

use App\Domain\Projects\ProjectId;
use App\Domain\Projects\ProjectRepositoryInterface;
use App\Domain\Shared\Exceptions\DomainException;
use App\Application\Tasks\TaskResponse;
use App\Domain\Tasks\TaskRepositoryInterface;

final class ShowProjectService
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projects,
        private readonly TaskRepositoryInterface $tasks,
    ) {
    }

    public function handle(string $projectId): ProjectResponse
    {
        $project = $this->projects->find(ProjectId::fromString($projectId));

        if (!$project) {
            throw new DomainException('Project not found.');
        }

        $tasks = array_map(
            fn ($task) => TaskResponse::fromTask($task),
            $this->tasks->forProject($project->id())
        );

        return ProjectResponse::fromProject($project, $tasks);
    }
}
