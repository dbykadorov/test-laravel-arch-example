<?php

namespace App\Application\Tasks;

use App\Domain\Projects\ProjectId;
use App\Domain\Projects\ProjectRepositoryInterface;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Tasks\TaskRepositoryInterface;

final class ListProjectTasksService
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projects,
        private readonly TaskRepositoryInterface $tasks,
    ) {
    }

    /**
     * @return TaskResponse[]
     */
    public function handle(string $projectId): array
    {
        $project = $this->projects->find(ProjectId::fromString($projectId));

        if (!$project) {
            throw new DomainException('Project not found.');
        }

        return array_map(
            fn ($task) => TaskResponse::fromTask($task),
            $this->tasks->forProject($project->id())
        );
    }
}
