<?php

namespace App\Domain\Projects;

interface ProjectRepositoryInterface
{
    public function save(Project $project): Project;

    public function find(ProjectId $id): ?Project;

    /**
     * @return Project[]
     */
    public function all(): array;

    public function delete(Project $project): void;
}
