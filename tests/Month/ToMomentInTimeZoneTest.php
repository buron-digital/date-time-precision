<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Month;

use BuronDigital\DateTimePrecision\Moment;
use BuronDigital\DateTimePrecision\Month;
use BuronDigital\DateTimePrecision\Year;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Month::class)]
final class ToMomentInTimeZoneTest extends TestCase
{
    #[Test]
    #[DataProvider('dataProvider')]
    public function to_moment_in_time_zone_works(
        Moment $expectedResult,
        Month $month,
        \DateTimeZone $timeZone,
    ): void {
        // -- Act & Assert
        self::assertEquals($expectedResult, $month->toMomentInTimeZone($timeZone));
    }

    /**
     * @return array<string, array{
     *   0: Moment,
     *   1: Month,
     *   2: \DateTimeZone,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'october 2022 in Europe/Berlin' => [
                Moment::fromStringInTimeZone('2022-10-01 00:00:00', new \DateTimeZone('Europe/Berlin')),
                Month::fromString('2022-10'),
                new \DateTimeZone('Europe/Berlin'),
            ],
            'october 2023 in UTC' => [
                Moment::fromStringInTimeZone('2023-10-01 00:00:00', new \DateTimeZone('UTC')),
                Month::fromString('2023-10'),
                new \DateTimeZone('UTC'),
            ],
            'before year 100' => [
                Moment::fromString('0005-03-01 00:00:00'),
                new Month(new Year(5), 3),
                new \DateTimeZone('UTC'),
            ],
            'last supported year of date' => [
                Moment::fromDateTime(new \DateTimeImmutable('2000-01-01', new \DateTimeZone('UTC'))->setDate(32767, 12, 1)),
                new Month(new Year(32767), 12),
                new \DateTimeZone('UTC'),
            ],
        ];
    }
}
