<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Projects\ProjectId;
use App\Domain\Tasks\DueDate;
use App\Domain\Tasks\Task;
use App\Domain\Tasks\TaskDescription;
use App\Domain\Tasks\TaskId;
use App\Domain\Tasks\TaskStatus;
use App\Domain\Tasks\TaskTitle;
use App\Infrastructure\Persistence\Eloquent\Models\TaskModel;
use DateTimeImmutable;

final class TaskMapper
{
    public static function toDomain(TaskModel $model): Task
    {
        return Task::reconstitute(
            TaskId::fromString($model->id),
            ProjectId::fromString($model->project_id),
            new TaskTitle($model->title),
            $model->description ? new TaskDescription($model->description) : null,
            TaskStatus::from($model->status),
            $model->due_date ? DueDate::fromString($model->due_date) : null,
            new DateTimeImmutable($model->created_at),
            new DateTimeImmutable($model->updated_at ?? $model->created_at),
        );
    }

    public static function toPersistence(Task $task, ?TaskModel $model = null): TaskModel
    {
        $model ??= new TaskModel();

        $model->id = $task->id()->value();
        $model->project_id = $task->projectId()->value();
        $model->title = $task->title()->value();
        $model->description = $task->description()?->value();
        $model->status = $task->status()->value;
        $model->due_date = $task->dueDate()?->asDateString();

        return $model;
    }
}
