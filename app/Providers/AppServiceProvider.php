<?php

namespace App\Providers;

use App\Domain\Projects\ProjectRepositoryInterface;
use App\Domain\Shared\Events\DomainEventBus;
use App\Domain\Tasks\TaskRepositoryInterface;
use App\Infrastructure\Bus\LaravelDomainEventBus;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentProjectRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentTaskRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ProjectRepositoryInterface::class, EloquentProjectRepository::class);
        $this->app->bind(TaskRepositoryInterface::class, EloquentTaskRepository::class);
        $this->app->bind(DomainEventBus::class, LaravelDomainEventBus::class);
    }

    public function boot(): void
    {
    }
}
