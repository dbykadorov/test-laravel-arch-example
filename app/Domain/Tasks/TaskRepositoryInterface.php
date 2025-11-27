<?php

namespace App\Domain\Tasks;

use App\Domain\Projects\ProjectId;

interface TaskRepositoryInterface
{
    public function save(Task $task): Task;

    public function find(TaskId $id): ?Task;

    /**
     * @return Task[]
     */
    public function forProject(ProjectId $projectId): array;

    public function projectHasOpenTasks(ProjectId $projectId): bool;

    public function delete(Task $task): void;
}
