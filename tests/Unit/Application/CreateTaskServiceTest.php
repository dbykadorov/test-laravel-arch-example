<?php

namespace Tests\Unit\Application;

use App\Application\Tasks\CreateTaskData;
use App\Application\Tasks\CreateTaskService;
use App\Domain\Projects\Project;
use App\Domain\Projects\ProjectId;
use App\Domain\Projects\ProjectName;
use App\Domain\Projects\ProjectRepositoryInterface;
use App\Domain\Shared\Events\DomainEvent;
use App\Domain\Shared\Events\DomainEventBus;
use App\Domain\Tasks\Task;
use App\Domain\Tasks\TaskId;
use App\Domain\Tasks\TaskRepositoryInterface;
use PHPUnit\Framework\TestCase;

class CreateTaskServiceTest extends TestCase
{
    public function test_it_creates_task_for_active_project(): void
    {
        $project = Project::create(new ProjectName('Service Layer Demo'));

        $projectRepository = new class($project) implements ProjectRepositoryInterface {
            public function __construct(private Project $project) {}
            public function save(Project $project): Project { return $project; }
            public function find(ProjectId $id): ?Project { return $id->equals($this->project->id()) ? $this->project : null; }
            public function all(): array { return [$this->project]; }
            public function delete(Project $project): void {}
        };

        $taskRepository = new class implements TaskRepositoryInterface {
            public array $tasks = [];
            public function save(Task $task): Task { $this->tasks[$task->id()->value()] = $task; return $task; }
            public function find(TaskId $id): ?Task { return $this->tasks[$id->value()] ?? null; }
            public function forProject(ProjectId $projectId): array { return array_values($this->tasks); }
            public function projectHasOpenTasks(ProjectId $projectId): bool { return false; }
            public function delete(Task $task): void { unset($this->tasks[$task->id()->value()]); }
        };

        $bus = new class implements DomainEventBus {
            public array $events = [];
            public function publish(DomainEvent $event): void { $this->events[] = $event; }
        };

        $service = new CreateTaskService($projectRepository, $taskRepository, $bus);

        $response = $service->handle(new CreateTaskData($project->id()->value(), 'Unit test task', null, null));

        $this->assertArrayHasKey($response->id, $taskRepository->tasks);
        $this->assertSame('Unit test task', $response->title);
    }
}
