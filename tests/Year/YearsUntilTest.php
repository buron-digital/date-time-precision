<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Year;

use BuronDigital\DateTimePrecision\PeriodLimit;
use BuronDigital\DateTimePrecision\Year;
use BuronDigital\DateTimePrecision\Years;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Year::class)]
final class YearsUntilTest extends TestCase
{
    /**
     * @param list<Year> $expectedResult
     */
    #[Test]
    #[DataProvider('dataProvider')]
    public function years_until_works(
        array $expectedResult,
        Year $startYear,
        Year $endYear,
        PeriodLimit $periodLimit,
    ): void {
        // -- Act & Assert
        self::assertEquals(new Years($expectedResult), $startYear->yearsUntil($endYear, $periodLimit));
    }

    /**
     * @return array<string, array{
     *   0: array<int, Year>,
     *   1: Year,
     *   2: Year,
     *   3: PeriodLimit,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'two years apart with start and end included' => [
                [
                    Year::fromString('2021'),
                    Year::fromString('2022'),
                    Year::fromString('2023'),
                ],
                Year::fromString('2021'),
                Year::fromString('2023'),
                PeriodLimit::INCLUDING_START_AND_END,
            ],
            'two years apart with start included' => [
                [
                    Year::fromString('2022'),
                    Year::fromString('2023'),
                ],
                Year::fromString('2022'),
                Year::fromString('2024'),
                PeriodLimit::INCLUDING_START,
            ],
            'two years apart with end included' => [
                [
                    Year::fromString('2023'),
                    Year::fromString('2024'),
                ],
                Year::fromString('2022'),
                Year::fromString('2024'),
                PeriodLimit::INCLUDING_END,
            ],
            'two years apart with start and end excluded' => [
                [
                    Year::fromString('2023'),
                ],
                Year::fromString('2022'),
                Year::fromString('2024'),
                PeriodLimit::EXCLUDING_START_AND_END,
            ],
            'two years apart with start after end' => [
                [],
                Year::fromString('2024'),
                Year::fromString('2022'),
                PeriodLimit::INCLUDING_START,
            ],
            'same year with start and end included' => [
                [
                    new Year(2022),
                ],
                new Year(2022),
                new Year(2022),
                PeriodLimit::INCLUDING_START_AND_END,
            ],
            'same year with start included' => [
                [],
                new Year(2022),
                new Year(2022),
                PeriodLimit::INCLUDING_START,
            ],
            'same year with end included' => [
                [],
                new Year(2022),
                new Year(2022),
                PeriodLimit::INCLUDING_END,
            ],
            'start directly after end with start and end included' => [
                [],
                new Year(2023),
                new Year(2022),
                PeriodLimit::INCLUDING_START_AND_END,
            ],
            'across year 100' => [
                [
                    new Year(99),
                    new Year(100),
                ],
                new Year(99),
                new Year(100),
                PeriodLimit::INCLUDING_START_AND_END,
            ],
        ];
    }
}
