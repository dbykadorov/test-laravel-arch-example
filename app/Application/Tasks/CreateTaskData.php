<?php

namespace App\Application\Tasks;

final class CreateTaskData
{
    public function __construct(
        public readonly string $projectId,
        public readonly string $title,
        public readonly ?string $description,
        public readonly ?string $dueDate,
    ) {
    }
}
