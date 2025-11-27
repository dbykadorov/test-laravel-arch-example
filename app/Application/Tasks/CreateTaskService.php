<?php

namespace App\Application\Tasks;
use App\Domain\Projects\ProjectId;
use App\Domain\Projects\ProjectRepositoryInterface;
use App\Domain\Shared\Events\DomainEventBus;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Tasks\DueDate;
use App\Domain\Tasks\Task;
use App\Domain\Tasks\TaskDescription;
use App\Domain\Tasks\TaskRepositoryInterface;
use App\Domain\Tasks\TaskTitle;

final class CreateTaskService
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projects,
        private readonly TaskRepositoryInterface $tasks,
        private readonly DomainEventBus $events,
    ) {
    }

    public function handle(CreateTaskData $data): TaskResponse
    {
        $project = $this->projects->find(ProjectId::fromString($data->projectId));

        if (!$project) {
            throw new DomainException('Project not found.');
        }

        if (!$project->status()->canAcceptTasks()) {
            throw new DomainException('Tasks cannot be added to archived projects.');
        }

        $task = Task::create(
            $project->id(),
            new TaskTitle($data->title),
            $data->description ? new TaskDescription($data->description) : null,
            $data->dueDate ? DueDate::fromString($data->dueDate) : null,
        );

        $this->tasks->save($task);

        foreach ($task->releaseEvents() as $event) {
            $this->events->publish($event);
        }

        return TaskResponse::fromTask($task);
    }
}
