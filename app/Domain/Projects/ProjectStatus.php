<?php

namespace App\Domain\Projects;

enum ProjectStatus: string
{
    case ACTIVE = 'active';
    case ARCHIVED = 'archived';

    public function canAcceptTasks(): bool
    {
        return $this === self::ACTIVE;
    }
}
