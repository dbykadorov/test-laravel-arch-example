<?php

namespace Tests\Unit\Domain\Projects;

use App\Domain\Projects\Project;
use App\Domain\Projects\ProjectName;
use App\Domain\Projects\ProjectStatus;
use App\Domain\Shared\Exceptions\DomainException;
use PHPUnit\Framework\TestCase;

class ProjectTest extends TestCase
{
    public function test_project_is_active_when_created(): void
    {
        $project = Project::create(new ProjectName('Demo Project'));

        $this->assertSame(ProjectStatus::ACTIVE, $project->status());
        $this->assertNotEmpty($project->id()->value());
    }

    public function test_project_cannot_be_deleted_with_open_tasks(): void
    {
        $project = Project::create(new ProjectName('Restricted Project'));

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Project cannot be deleted while tasks are still open.');

        $project->assertDeletable(true);
    }
}
