<?php

namespace App\Application\Tasks;

use App\Domain\Tasks\Task;

final class TaskResponse
{
    private function __construct(
        public readonly string $id,
        public readonly string $projectId,
        public readonly string $title,
        public readonly ?string $description,
        public readonly string $status,
        public readonly ?string $dueDate,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {
    }

    public static function fromTask(Task $task): self
    {
        return new self(
            $task->id()->value(),
            $task->projectId()->value(),
            $task->title()->value(),
            $task->description()?->value(),
            $task->status()->value,
            $task->dueDate()?->asDateString(),
            $task->createdAt()->format(DATE_ATOM),
            $task->updatedAt()->format(DATE_ATOM),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->projectId,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'due_date' => $this->dueDate,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
