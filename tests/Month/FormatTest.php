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
final class FormatTest extends TestCase
{
    #[Test]
    #[DataProvider('dataProvider')]
    public function format_works(
        string $expectedResult,
        Month $date,
        string $format,
    ): void {
        // -- Act & Assert
        self::assertSame($expectedResult, $date->format($format));
    }

    /**
     * @return array<string, array{
     *   0: string,
     *   1: Month,
     *   2: string,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'format to atom' => [
                '2022-10-01T00:00:00+00:00',
                Month::fromString('2022-10'),
                \DateTimeInterface::ATOM,
            ],
            'format to date format' => [
                '2022-10-01',
                Month::fromString('2022-10'),
                'Y-m-d',
            ],
            'format time' => [
                '00:00:00',
                Month::fromString('2022-10'),
                'H:i:s',
            ],
            'before year 100' => [
                '0005-03-01',
                new Month(new Year(5), 3),
                'Y-m-d',
            ],
        ];
    }

    #[Test]
    public function format_is_independent_of_default_timezone(): void
    {
        // -- Arrange
        $defaultTimeZone = date_default_timezone_get();
        date_default_timezone_set('Europe/Berlin');

        try {
            // -- Act & Assert
            self::assertSame('2022-10-01T00:00:00+00:00', Month::fromString('2022-10')->format(\DateTimeInterface::ATOM));
        } finally {
            date_default_timezone_set($defaultTimeZone);
        }
    }
}
