<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Month;

use BuronDigital\DateTimePrecision\Month;
use BuronDigital\DateTimePrecision\Year;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Month::class)]
final class NumberOfDaysTest extends TestCase
{
    #[Test]
    #[DataProvider('dataProvider')]
    public function number_of_days_works(
        int $expectedResult,
        Month $month,
    ): void {
        // -- Act & Assert
        self::assertSame($expectedResult, $month->numberOfDays());
    }

    /**
     * @return array<string, array{
     *   0: int,
     *   1: Month,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'january' => [31, Month::fromString('2026-01')],
            'april' => [30, Month::fromString('2026-04')],
            'february' => [28, Month::fromString('2026-02')],
            'february in leap year' => [29, Month::fromString('2024-02')],
            'february in year divisible by 100' => [28, Month::fromString('1900-02')],
            'february in year divisible by 400' => [29, Month::fromString('2000-02')],
            'march' => [31, Month::fromString('2026-03')],
            'may' => [31, Month::fromString('2026-05')],
            'june' => [30, Month::fromString('2026-06')],
            'july' => [31, Month::fromString('2026-07')],
            'august' => [31, Month::fromString('2026-08')],
            'september' => [30, Month::fromString('2026-09')],
            'october' => [31, Month::fromString('2026-10')],
            'november' => [30, Month::fromString('2026-11')],
            'december' => [31, Month::fromString('2026-12')],
        ];
    }

    #[Test]
    public function number_of_days_works_for_leap_year_zero(): void
    {
        // -- Act & Assert
        self::assertSame(29, new Month(new Year(0), 2)->numberOfDays());
    }
}
