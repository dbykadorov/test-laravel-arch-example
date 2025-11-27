<?php

namespace App\Domain\Shared\Events;

interface DomainEvent
{
    public function name(): string;

    /**
     * @return array<string, mixed>
     */
    public function payload(): array;

    public function occurredOn(): \DateTimeImmutable;
}
