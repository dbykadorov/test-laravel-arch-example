<?php

namespace App\Application\Projects;

use App\Domain\Projects\Project;
use App\Domain\Projects\ProjectName;
use App\Domain\Projects\ProjectRepositoryInterface;

final class CreateProjectService
{
    public function __construct(private readonly ProjectRepositoryInterface $projects)
    {
    }

    public function handle(CreateProjectData $data): ProjectResponse
    {
        $project = Project::create(new ProjectName($data->name));
        $stored = $this->projects->save($project);

        return ProjectResponse::fromProject($stored);
    }
}
