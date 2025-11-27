<?php

namespace App\Domain\Shared\ValueObjects;

use App\Domain\Shared\Exceptions\DomainValidationException;
use Ramsey\Uuid\Uuid as RamseyUuid;

abstract class UuidValueObject
{
    public function __construct(protected string $value)
    {
        if (!RamseyUuid::isValid($value)) {
            throw new DomainValidationException('Value must be a valid UUID.');
        }
    }

    public static function random(): static
    {
        return new static(RamseyUuid::uuid4()->toString());
    }

    public static function fromString(string $value): static
    {
        return new static($value);
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
