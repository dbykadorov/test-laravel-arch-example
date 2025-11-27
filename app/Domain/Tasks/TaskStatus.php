<?php

namespace App\Domain\Tasks;

enum TaskStatus: string
{
    case TODO = 'todo';
    case IN_PROGRESS = 'in_progress';
    case DONE = 'done';

    public function isDone(): bool
    {
        return $this === self::DONE;
    }
}
