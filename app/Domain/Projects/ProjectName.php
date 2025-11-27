<?php

namespace App\Domain\Projects;

use App\Domain\Shared\Exceptions\DomainValidationException;

final class ProjectName
{
    public function __construct(private readonly string $value)
    {
        if (trim($value) === '') {
            throw new DomainValidationException('Project name is required.');
        }
    }

    public function value(): string
    {
        return $this->value;
    }
}
