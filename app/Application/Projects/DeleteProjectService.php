<?php

namespace App\Application\Projects;

use App\Domain\Projects\ProjectId;
use App\Domain\Projects\ProjectRepositoryInterface;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Tasks\TaskRepositoryInterface;

final class DeleteProjectService
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projects,
        private readonly TaskRepositoryInterface $tasks,
    ) {
    }

    public function handle(string $projectId): void
    {
        $project = $this->projects->find(ProjectId::fromString($projectId));

        if (!$project) {
            throw new DomainException('Project not found.');
        }

        $project->assertDeletable($this->tasks->projectHasOpenTasks($project->id()));

        $this->projects->delete($project);
    }
}
