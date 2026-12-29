<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Month;

use BuronDigital\DateTimePrecision\Date;
use BuronDigital\DateTimePrecision\Month;
use BuronDigital\DateTimePrecision\Year;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Month::class)]
final class FirstAndLastDayBeforeYear1000Test extends TestCase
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
}
