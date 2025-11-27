<?php

namespace App\Domain\Tasks;

use App\Domain\Shared\Exceptions\DomainValidationException;
use DateTimeImmutable;

final class DueDate
{
    public function __construct(private readonly DateTimeImmutable $value)
    {
        $today = (new DateTimeImmutable('today'))->setTime(0, 0);
        $candidate = $value->setTime(0, 0);

        if ($candidate < $today) {
            throw new DomainValidationException('Due date cannot be set in the past.');
        }
    }

    public static function fromString(string $value): self
    {
        return new self(new DateTimeImmutable($value));
    }

    public function value(): DateTimeImmutable
    {
        return $this->value;
    }

    public function asDateString(): string
    {
        return $this->value->format('Y-m-d');
    }
}
