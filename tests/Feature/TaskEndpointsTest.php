<?php

namespace Tests\Feature;

use App\Infrastructure\Persistence\Eloquent\Models\ProjectModel;
use App\Infrastructure\Persistence\Eloquent\Models\TaskModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TaskEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_task_for_project(): void
    {
        $project = ProjectModel::create([
            'id' => (string) Str::uuid(),
            'name' => 'Task API',
            'status' => 'active',
        ]);

        $this->postJson("/api/projects/{$project->id}/tasks", [
            'title' => 'Ship feature',
            'due_date' => now()->addDay()->format('Y-m-d'),
        ])->assertCreated()->assertJsonPath('data.title', 'Ship feature');
    }

    public function test_can_update_task_status(): void
    {
        $project = ProjectModel::create([
            'id' => (string) Str::uuid(),
            'name' => 'Task Update',
            'status' => 'active',
        ]);

        $task = TaskModel::create([
            'id' => (string) Str::uuid(),
            'project_id' => $project->id,
            'title' => 'Code review',
            'status' => 'todo',
        ]);

        $this->patchJson("/api/tasks/{$task->id}", [
            'status' => 'done',
        ])->assertOk()->assertJsonPath('data.status', 'done');
    }
}
