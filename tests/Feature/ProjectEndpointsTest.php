<?php

namespace Tests\Feature;

use App\Infrastructure\Persistence\Eloquent\Models\ProjectModel;
use App\Infrastructure\Persistence\Eloquent\Models\TaskModel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ProjectEndpointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_and_list_projects(): void
    {
        $this->postJson('/api/projects', ['name' => 'API Driven'])->assertCreated();

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data' => [['id', 'name', 'status', 'tasks']]]);
    }

    public function test_cannot_delete_project_with_open_tasks(): void
    {
        $project = ProjectModel::create([
            'id' => (string) Str::uuid(),
            'name' => 'Protected',
            'status' => 'active',
        ]);

        TaskModel::create([
            'id' => (string) Str::uuid(),
            'project_id' => $project->id,
            'title' => 'Incomplete',
            'status' => 'todo',
        ]);

        $this->deleteJson("/api/projects/{$project->id}")
            ->assertStatus(422)
            ->assertJsonPath('error.message', 'Project cannot be deleted while tasks are still open.');
    }
}
