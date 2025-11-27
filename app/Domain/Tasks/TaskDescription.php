<?php

namespace App\Domain\Tasks;

final class TaskDescription
{
    public function __construct(private readonly ?string $value)
    {
    }

    public function value(): ?string
    {
        return $this->value;
    }
}
