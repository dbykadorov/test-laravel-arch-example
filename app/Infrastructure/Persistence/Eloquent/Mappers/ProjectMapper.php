<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Projects\Project;
use App\Domain\Projects\ProjectId;
use App\Domain\Projects\ProjectName;
use App\Domain\Projects\ProjectStatus;
use App\Infrastructure\Persistence\Eloquent\Models\ProjectModel;
use DateTimeImmutable;

final class ProjectMapper
{
    public static function toDomain(ProjectModel $model): Project
    {
        return Project::reconstitute(
            ProjectId::fromString($model->id),
            new ProjectName($model->name),
            ProjectStatus::from($model->status),
            new DateTimeImmutable($model->created_at),
            new DateTimeImmutable($model->updated_at ?? $model->created_at),
        );
    }

    public static function toPersistence(Project $project, ?ProjectModel $model = null): ProjectModel
    {
        $model ??= new ProjectModel();

        $model->id = $project->id()->value();
        $model->name = $project->name()->value();
        $model->status = $project->status()->value;

        return $model;
    }
}
