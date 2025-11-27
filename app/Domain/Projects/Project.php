<?php

namespace App\Domain\Projects;

use App\Domain\Shared\Exceptions\DomainException;
use DateTimeImmutable;

final class Project
{
    private function __construct(
        private readonly ProjectId $id,
        private ProjectName $name,
        private ProjectStatus $status,
        private readonly DateTimeImmutable $createdAt,
        private DateTimeImmutable $updatedAt,
    ) {
    }

    public static function create(ProjectName $name): self
    {
        $now = new DateTimeImmutable();

        return new self(ProjectId::random(), $name, ProjectStatus::ACTIVE, $now, $now);
    }

    public static function reconstitute(
        ProjectId $id,
        ProjectName $name,
        ProjectStatus $status,
        DateTimeImmutable $createdAt,
        DateTimeImmutable $updatedAt,
    ): self {
        return new self($id, $name, $status, $createdAt, $updatedAt);
    }

    public function rename(ProjectName $name): void
    {
        $this->name = $name;
        $this->touch();
    }

    public function archive(): void
    {
        $this->status = ProjectStatus::ARCHIVED;
        $this->touch();
    }

    public function assertDeletable(bool $hasIncompleteTasks): void
    {
        if ($hasIncompleteTasks) {
            throw new DomainException('Project cannot be deleted while tasks are still open.');
        }
    }

    public function id(): ProjectId
    {
        return $this->id;
    }

    public function name(): ProjectName
    {
        return $this->name;
    }

    public function status(): ProjectStatus
    {
        return $this->status;
    }

    public function createdAt(): DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function updatedAt(): DateTimeImmutable
    {
        return $this->updatedAt;
    }

    private function touch(): void
    {
        $this->updatedAt = new DateTimeImmutable();
    }
}
