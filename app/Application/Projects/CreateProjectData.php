<?php

namespace App\Application\Projects;

final class CreateProjectData
{
    public function __construct(public readonly string $name)
    {
    }
}
