<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Date;

use BuronDigital\DateTimePrecision\Date;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Date::class)]
final class FormatTest extends TestCase
{
    #[Test]
    #[DataProvider('dataProvider')]
    public function format_works(
        string $expectedResult,
        Date $date,
        string $format,
    ): void {
        // -- Act & Assert
        self::assertSame($expectedResult, $date->format($format));
    }

    /**
     * @return array<string, array{
     *   0: string,
     *   1: Date,
     *   2: string,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'format to atom' => [
                '2022-10-08T00:00:00+00:00',
                Date::fromString('2022-10-08'),
                \DateTimeInterface::ATOM,
            ],
            'format to date format' => [
                '2022-10-08',
                Date::fromString('2022-10-08'),
                'Y-m-d',
            ],
            'format time' => [
                '00:00:00',
                Date::fromString('2022-10-08'),
                'H:i:s',
            ],
            'before year 100' => [
                '0005-03-01',
                Date::fromString('0005-03-01'),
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
            self::assertSame('2022-10-08T00:00:00+00:00', Date::fromString('2022-10-08')->format(\DateTimeInterface::ATOM));
        } finally {
            date_default_timezone_set($defaultTimeZone);
        }
    }
}
