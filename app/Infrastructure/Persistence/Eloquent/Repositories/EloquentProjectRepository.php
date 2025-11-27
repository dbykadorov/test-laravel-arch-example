<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories;

use App\Domain\Projects\Project;
use App\Domain\Projects\ProjectId;
use App\Domain\Projects\ProjectRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\ProjectMapper;
use App\Infrastructure\Persistence\Eloquent\Models\ProjectModel;

final class EloquentProjectRepository implements ProjectRepositoryInterface
{
    public function save(Project $project): Project
    {
        $model = ProjectModel::query()->find($project->id()->value());
        $model = ProjectMapper::toPersistence($project, $model);
        $model->save();

        return $project;
    }

    public function find(ProjectId $id): ?Project
    {
        $model = ProjectModel::query()->find($id->value());

        return $model ? ProjectMapper::toDomain($model) : null;
    }

    public function all(): array
    {
        return ProjectModel::query()
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (ProjectModel $model) => ProjectMapper::toDomain($model))
            ->all();
    }

    public function delete(Project $project): void
    {
        ProjectModel::query()->whereKey($project->id()->value())->delete();
    }
}
