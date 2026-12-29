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
final class CompareToTest extends TestCase
{
    #[Test]
    #[DataProvider('dataProvider')]
    public function compare_to_works(
        int $expectedResult,
        Month $month,
        Month $comparator,
    ): void {
        // -- Act & Assert
        self::assertSame($expectedResult, $month->compareTo($comparator));
    }

    /**
     * @return array<string, array{
     *   0: int,
     *   1: Month,
     *   2: Month,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'previous year' => [
                1,
                Month::fromString('2022-10'),
                Month::fromString('2021-10'),
            ],
            'same month' => [
                0,
                Month::fromString('2022-10'),
                Month::fromString('2022-10'),
            ],
            'next year' => [
                -1,
                Month::fromString('2022-10'),
                Month::fromString('2023-10'),
            ],
            'next month' => [
                -1,
                Month::fromString('2022-10'),
                Month::fromString('2022-11'),
            ],
            'year before 100 with same last digits' => [
                -1,
                new Month(new Year(5), 3),
                new Month(new Year(2005), 3),
            ],
        ];
    }
}
