<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Projects\ProjectId;
use App\Domain\Tasks\Task;
use App\Domain\Tasks\TaskId;
use App\Domain\Tasks\TaskRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\TaskMapper;
use App\Infrastructure\Persistence\Eloquent\Models\TaskModel;

final class EloquentTaskRepository implements TaskRepositoryInterface
{
    public function save(Task $task): Task
    {
        $model = TaskModel::query()->find($task->id()->value());
        $model = TaskMapper::toPersistence($task, $model);
        $model->save();

        return $task;
    }

    public function find(TaskId $id): ?Task
    {
        $model = TaskModel::query()->find($id->value());

        return $model ? TaskMapper::toDomain($model) : null;
    }

    public function forProject(ProjectId $projectId): array
    {
        return TaskModel::query()
            ->where('project_id', $projectId->value())
            ->orderBy('due_date')
            ->get()
            ->map(fn (TaskModel $model) => TaskMapper::toDomain($model))
            ->all();
    }

    public function projectHasOpenTasks(ProjectId $projectId): bool
    {
        return TaskModel::query()
            ->where('project_id', $projectId->value())
            ->where('status', '!=', 'done')
            ->exists();
    }

    public function delete(Task $task): void
    {
        TaskModel::query()->whereKey($task->id()->value())->delete();
    }
}
