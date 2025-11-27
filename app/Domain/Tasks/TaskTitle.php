<?php

namespace App\Domain\Tasks;

use App\Domain\Shared\Exceptions\DomainValidationException;

final class TaskTitle
{
    public function __construct(private readonly string $value)
    {
        if (trim($value) === '') {
            throw new DomainValidationException('Task title is required.');
        }
    }

    public function value(): string
    {
        return $this->value;
    }
}
