<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Date;

use BuronDigital\DateTimePrecision\Date;
use BuronDigital\DateTimePrecision\Day;
use BuronDigital\DateTimePrecision\Moment;
use BuronDigital\DateTimePrecision\Month;
use BuronDigital\DateTimePrecision\Time;
use BuronDigital\DateTimePrecision\Year;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Date::class)]
final class AtTimeInTimeZoneTest extends TestCase
{
    #[Test]
    #[DataProvider('dataProvider')]
    public function at_time_in_time_zone_works(
        Moment $expectedResult,
        Date $date,
        Time $time,
        \DateTimeZone $timeZone,
    ): void {
        // -- Act & Assert
        self::assertTrue($expectedResult->isEqualTo($date->atTimeInTimeZone($time, $timeZone)));
    }

    /**
     * @return array<string, array{
     *   0: Moment,
     *   1: Date,
     *   2: Time,
     *   3: \DateTimeZone,
     * }>
     */
    public static function dataProvider(): array
    {
        return [
            'in UTC' => [
                Moment::fromString('2026-06-01 10:00:00'),
                Date::fromString('2026-06-01'),
                Time::fromString('10:00:00'),
                new \DateTimeZone('UTC'),
            ],
            'before year 100' => [
                Moment::fromString('0005-03-01 10:00:00'),
                Date::fromString('0005-03-01'),
                Time::fromString('10:00:00'),
                new \DateTimeZone('UTC'),
            ],
            'last supported year' => [
                Moment::fromDateTime(new \DateTimeImmutable('2000-01-01 10:00:00', new \DateTimeZone('UTC'))->setDate(32767, 12, 31)),
                new Date(new Month(new Year(32767), 12), new Day(31)),
                Time::fromString('10:00:00'),
                new \DateTimeZone('UTC'),
            ],
            'in summer time' => [
                Moment::fromString('2026-06-01 08:00:00'),
                Date::fromString('2026-06-01'),
                Time::fromString('10:00:00'),
                new \DateTimeZone('Europe/Berlin'),
            ],
            'in winter time' => [
                Moment::fromString('2026-01-15 09:00:00'),
                Date::fromString('2026-01-15'),
                Time::fromString('10:00:00'),
                new \DateTimeZone('Europe/Berlin'),
            ],
            'shortly before midnight results in previous date in UTC' => [
                Moment::fromString('2026-01-14 22:30:00'),
                Date::fromString('2026-01-14'),
                Time::fromString('23:30:00'),
                new \DateTimeZone('Europe/Berlin'),
            ],
            'at time that does not exist' => [
                Moment::fromString('2026-03-29 01:30:00'),
                Date::fromString('2026-03-29'),
                Time::fromString('02:30:00'),
                new \DateTimeZone('Europe/Berlin'),
            ],
            'at time that exists twice' => [
                Moment::fromString('2026-10-25 00:30:00'),
                Date::fromString('2026-10-25'),
                Time::fromString('02:30:00'),
                new \DateTimeZone('Europe/Berlin'),
            ],
            'at midnight that exists twice' => [
                Moment::fromString('2026-11-01 04:00:00'),
                Date::fromString('2026-11-01'),
                Time::fromString('00:00:00'),
                new \DateTimeZone('America/Havana'),
            ],
            'on date with midnight that exists twice' => [
                // The rules of the timezone differ between versions of the timezone database, so the native result is the reference.
                Moment::fromStringInTimeZone('2026-11-01 10:00:00', new \DateTimeZone('America/Havana')),
                Date::fromString('2026-11-01'),
                Time::fromString('10:00:00'),
                new \DateTimeZone('America/Havana'),
            ],
            'on date with midnight that does not exist' => [
                Moment::fromString('2026-03-08 14:00:00'),
                Date::fromString('2026-03-08'),
                Time::fromString('10:00:00'),
                new \DateTimeZone('America/Havana'),
            ],
        ];
    }

    #[Test]
    public function at_time_in_time_zone_keeps_microseconds(): void
    {
        // -- Act
        $moment = Date::fromString('2026-06-01')->atTimeInTimeZone(
            new Time(10, 11, 12, 345678),
            new \DateTimeZone('Europe/Berlin'),
        );

        // -- Assert
        self::assertSame('2026-06-01T08:11:12.345678+00:00', $moment->normalize());
    }
}
