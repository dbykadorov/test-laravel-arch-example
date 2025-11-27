<?php

namespace App\Application\Tasks;

use App\Domain\Shared\Events\DomainEventBus;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Tasks\DueDate;
use App\Domain\Tasks\TaskDescription;
use App\Domain\Tasks\TaskId;
use App\Domain\Tasks\TaskRepositoryInterface;
use App\Domain\Tasks\TaskStatus;
use App\Domain\Tasks\TaskTitle;

final class UpdateTaskService
{
    public function __construct(
        private readonly TaskRepositoryInterface $tasks,
        private readonly DomainEventBus $events,
    ) {
    }

    public function handle(UpdateTaskData $data): TaskResponse
    {
        $task = $this->tasks->find(TaskId::fromString($data->taskId));

        if (!$task) {
            throw new DomainException('Task not found.');
        }

        $title = $data->title !== null ? new TaskTitle($data->title) : null;
        $description = $data->description !== null ? new TaskDescription($data->description) : null;
        $dueDate = $data->dueDate !== null ? DueDate::fromString($data->dueDate) : null;
        $status = $data->status !== null ? TaskStatus::from($data->status) : null;

        $task->update(title: $title, description: $description, dueDate: $dueDate, status: $status);

        if ($status?->isDone()) {
            $task->complete();
        }

        $this->tasks->save($task);

        foreach ($task->releaseEvents() as $event) {
            $this->events->publish($event);
        }

        return TaskResponse::fromTask($task);
    }
}
