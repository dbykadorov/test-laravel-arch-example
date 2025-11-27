<?php

namespace App\Application\Tasks;

final class UpdateTaskData
{
    public function __construct(
        public readonly string $taskId,
        public readonly ?string $title = null,
        public readonly ?string $description = null,
        public readonly ?string $dueDate = null,
        public readonly ?string $status = null,
    ) {
    }
}
