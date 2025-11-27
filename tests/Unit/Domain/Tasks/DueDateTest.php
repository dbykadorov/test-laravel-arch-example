<?php

namespace Tests\Unit\Domain\Tasks;

use App\Domain\Shared\Exceptions\DomainValidationException;
use App\Domain\Tasks\DueDate;
use PHPUnit\Framework\TestCase;

class DueDateTest extends TestCase
{
    public function test_due_date_cannot_be_in_past(): void
    {
        $this->expectException(DomainValidationException::class);
        new DueDate(new \DateTimeImmutable('yesterday'));
    }

    public function test_due_date_accepts_today(): void
    {
        $date = new \DateTimeImmutable('today');
        $dueDate = new DueDate($date);

        $this->assertSame($date->format('Y-m-d'), $dueDate->asDateString());
    }
}
