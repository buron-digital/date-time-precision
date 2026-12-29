<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Year;

use BuronDigital\DateTimePrecision\Year;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Year::class)]
final class FormatTest extends TestCase
{
    #[Test]
    #[DataProvider('dataProvider')]
    public function format_works(
        string $expectedResult,
        Year $date,
        string $format,
    ): void {
        // -- Act & Assert
        self::assertSame($expectedResult, $date->format($format));
    }

    /**
     * @return array<string, array{
     *   0: string,
     *   1: Year,
     *   2: string,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'format to atom' => [
                '2022-01-01T00:00:00+00:00',
                new Year(2022),
                \DateTimeInterface::ATOM,
            ],
            'format to date format' => [
                '2022-01-01',
                new Year(2022),
                'Y-m-d',
            ],
            'format time' => [
                '00:00:00',
                new Year(2022),
                'H:i:s',
            ],
            'before year 100' => [
                '0005-01-01',
                new Year(5),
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
            self::assertSame('2022-01-01T00:00:00+00:00', new Year(2022)->format(\DateTimeInterface::ATOM));
        } finally {
            date_default_timezone_set($defaultTimeZone);
        }
    }
}
