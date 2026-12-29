<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Year;

use BuronDigital\DateTimePrecision\Moment;
use BuronDigital\DateTimePrecision\Year;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Year::class)]
final class ToMomentInTimeZoneTest extends TestCase
{
    #[Test]
    #[DataProvider('dataProvider')]
    public function to_moment_in_time_zone_works(
        Moment $expectedResult,
        Year $year,
        \DateTimeZone $timeZone,
    ): void {
        // -- Act & Assert
        self::assertEquals($expectedResult, $year->toMomentInTimeZone($timeZone));
    }

    /**
     * @return array<string, array{
     *   0: Moment,
     *   1: Year,
     *   2: \DateTimeZone,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'year 2022 in Europe/Berlin' => [
                Moment::fromStringInTimeZone('2022-01-01 00:00:00', new \DateTimeZone('Europe/Berlin')),
                new Year(2022),
                new \DateTimeZone('Europe/Berlin'),
            ],
            'year 2023 in UTC' => [
                Moment::fromStringInTimeZone('2023-01-01 00:00:00', new \DateTimeZone('UTC')),
                new Year(2023),
                new \DateTimeZone('UTC'),
            ],
            'before year 100' => [
                Moment::fromString('0005-01-01 00:00:00'),
                new Year(5),
                new \DateTimeZone('UTC'),
            ],
            'last supported year of date' => [
                Moment::fromDateTime(new \DateTimeImmutable('2000-01-01', new \DateTimeZone('UTC'))->setDate(32767, 1, 1)),
                new Year(32767),
                new \DateTimeZone('UTC'),
            ],
        ];
    }
}
