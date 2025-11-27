<?php

namespace App\Domain\Shared\Events;

interface DomainEventBus
{
    public function publish(DomainEvent $event): void;
}
