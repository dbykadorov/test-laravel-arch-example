<?php

namespace App\Application\Projects;

use App\Application\Tasks\TaskResponse;
use App\Domain\Projects\Project;

final class ProjectResponse
{
    /** @param TaskResponse[] $tasks */
    private function __construct(
        public readonly string $id,
        public readonly string $name,
        public readonly string $status,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly array $tasks = [],
    ) {
    }

    /**
     * @param TaskResponse[] $tasks
     */
    public static function fromProject(Project $project, array $tasks = []): self
    {
        return new self(
            $project->id()->value(),
            $project->name()->value(),
            $project->status()->value,
            $project->createdAt()->format(DATE_ATOM),
            $project->updatedAt()->format(DATE_ATOM),
            $tasks,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'status' => $this->status,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
            'tasks' => array_map(fn (TaskResponse $task) => $task->toArray(), $this->tasks),
        ];
    }
}
