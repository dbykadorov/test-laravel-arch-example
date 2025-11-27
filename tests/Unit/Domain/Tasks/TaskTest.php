<?php

namespace Tests\Unit\Domain\Tasks;

use App\Domain\Projects\ProjectId;
use App\Domain\Tasks\Events\TaskCompleted;
use App\Domain\Tasks\Task;
use App\Domain\Tasks\TaskDescription;
use App\Domain\Tasks\TaskStatus;
use App\Domain\Tasks\TaskTitle;
use PHPUnit\Framework\TestCase;

class TaskTest extends TestCase
{
    public function test_task_records_event_when_completed(): void
    {
        $task = Task::create(ProjectId::random(), new TaskTitle('Write docs'));

        $task->complete();
        $events = $task->releaseEvents();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(TaskCompleted::class, $events[0]);
    }

    public function test_task_can_be_updated(): void
    {
        $task = Task::create(ProjectId::random(), new TaskTitle('Initial title'));

        $task->update(
            title: new TaskTitle('Updated title'),
            description: new TaskDescription('Updated description'),
            status: TaskStatus::IN_PROGRESS,
        );

        $this->assertSame('Updated title', $task->title()->value());
        $this->assertSame('Updated description', $task->description()?->value());
        $this->assertSame(TaskStatus::IN_PROGRESS, $task->status());
    }
}
