<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Month;

use BuronDigital\DateTimePrecision\Date;
use BuronDigital\DateTimePrecision\Day;
use BuronDigital\DateTimePrecision\Month;
use BuronDigital\DateTimePrecision\Year;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Month::class)]
final class FirstAndLastDayOfUncommonYearsTest extends TestCase
{
    #[Test]
    public function first_and_last_day_work_before_year_1000(): void
    {
        // -- Arrange
        $month = new Month(new Year(996), 2);

        // -- Act & Assert
        self::assertEquals(Date::fromString('0996-02-01'), $month->firstDay());
        self::assertEquals(Date::fromString('0996-02-29'), $month->lastDay());
    }

    #[Test]
    public function first_and_last_day_work_after_year_9999(): void
    {
        // -- Arrange
        $month = new Month(new Year(32767), 12);

        // -- Act & Assert
        self::assertEquals(new Date($month, new Day(1)), $month->firstDay());
        self::assertEquals(new Date($month, new Day(31)), $month->lastDay());
    }
}
