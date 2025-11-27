<?php

namespace App\Infrastructure\Bus;

use App\Domain\Shared\Events\DomainEvent;
use App\Domain\Shared\Events\DomainEventBus;
use Illuminate\Support\Facades\Event;

final class LaravelDomainEventBus implements DomainEventBus
{
    public function publish(DomainEvent $event): void
    {
        Event::dispatch($event);
    }
}
