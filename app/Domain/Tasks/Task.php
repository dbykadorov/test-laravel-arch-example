<?php

namespace App\Domain\Tasks;

use App\Domain\Projects\ProjectId;
use App\Domain\Shared\Events\RecordsEvents;
use App\Domain\Shared\Exceptions\DomainException;
use App\Domain\Tasks\Events\TaskCompleted;
use DateTimeImmutable;

final class Task
{
    use RecordsEvents;

    private function __construct(
        private readonly TaskId $id,
        private readonly ProjectId $projectId,
        private TaskTitle $title,
        private ?TaskDescription $description,
        private TaskStatus $status,
        private ?DueDate $dueDate,
        private readonly DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt,
    ) {
    }

    public static function create(
        ProjectId $projectId,
        TaskTitle $title,
        ?TaskDescription $description = null,
        ?DueDate $dueDate = null,
    ): self {
        $now = new DateTimeImmutable();

        return new self(
            TaskId::random(),
            $projectId,
            $title,
            $description,
            TaskStatus::TODO,
            $dueDate,
            $now,
            $now,
        );
    }

    public static function reconstitute(
        TaskId $id,
        ProjectId $projectId,
        TaskTitle $title,
        ?TaskDescription $description,
        TaskStatus $status,
        ?DueDate $dueDate,
        DateTimeImmutable $createdAt,
        DateTimeImmutable $updatedAt,
    ): self {
        return new self($id, $projectId, $title, $description, $status, $dueDate, $createdAt, $updatedAt);
    }

    public function update(
        ?TaskTitle $title = null,
        ?TaskDescription $description = null,
        ?DueDate $dueDate = null,
        ?TaskStatus $status = null,
    ): void {
        if ($title !== null) {
            $this->title = $title;
        }

        if ($description !== null) {
            $this->description = $description;
        }

        if ($dueDate !== null) {
            $this->dueDate = $dueDate;
        }

        if ($status !== null) {
            $this->status = $status;
        }

        $this->guardCompletion();
        $this->touch();
    }

    public function complete(): void
    {
        $this->status = TaskStatus::DONE;
        $this->guardCompletion();
        $this->touch();

        $this->record(new TaskCompleted($this->id));
    }

    private function guardCompletion(): void
    {
        if ($this->status->isDone() && trim($this->title->value()) === '') {
            throw new DomainException('Cannot complete a task without a title.');
        }
    }

    public function id(): TaskId
    {
        return $this->id;
    }

    public function projectId(): ProjectId
    {
        return $this->projectId;
    }

    public function title(): TaskTitle
    {
        return $this->title;
    }

    public function description(): ?TaskDescription
    {
        return $this->description;
    }

    public function status(): TaskStatus
    {
        return $this->status;
    }

    public function dueDate(): ?DueDate
    {
        return $this->dueDate;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    private function touch(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
}
