<?php

namespace App\Domain\Tasks\Events;

use App\Domain\Shared\Events\DomainEvent;
use App\Domain\Tasks\TaskId;
use DateTimeImmutable;

final class TaskCompleted implements DomainEvent
{
    private readonly DateTimeImmutable $occurredOn;

    public function __construct(private readonly TaskId $taskId)
    {
        $this->occurredOn = new DateTimeImmutable();
    }

    public function name(): string
    {
        return 'task.completed';
    }

    public function payload(): array
    {
        return [
            'task_id' => $this->taskId->value(),
        ];
    }

    public function occurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }
}
