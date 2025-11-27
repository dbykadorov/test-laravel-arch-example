<?php

namespace Database\Seeders;

use App\Infrastructure\Persistence\Eloquent\Models\ProjectModel;
use App\Infrastructure\Persistence\Eloquent\Models\TaskModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Architecture Refresh',
                'status' => 'active',
                'tasks' => [
                    ['title' => 'Model domain', 'description' => 'Capture aggregate boundaries', 'status' => 'todo'],
                    ['title' => 'Write tests', 'description' => 'Cover project and task services', 'status' => 'in_progress'],
                ],
            ],
            [
                'name' => 'Developer Onboarding',
                'status' => 'active',
                'tasks' => [
                    ['title' => 'Prepare README', 'description' => 'Add Docker instructions', 'status' => 'done'],
                    ['title' => 'Create seed data', 'description' => null, 'status' => 'todo'],
                ],
            ],
        ];

        foreach ($projects as $projectData) {
            $project = ProjectModel::create([
                'id' => (string) Str::uuid(),
                'name' => $projectData['name'],
                'status' => $projectData['status'],
            ]);

            foreach ($projectData['tasks'] as $taskData) {
                TaskModel::create([
                    'id' => (string) Str::uuid(),
                    'project_id' => $project->id,
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'status' => $taskData['status'],
                ]);
            }
        }
    }
}
