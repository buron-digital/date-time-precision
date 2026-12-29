<?php

declare(strict_types=1);

namespace BuronDigital\DateTimePrecision\Year;

use BuronDigital\DateTimePrecision\Year;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[CoversClass(Year::class)]
final class NextTest extends TestCase
{
    #[Test]
    public function next_works(): void
    {
        // -- Act & Assert
        self::assertEquals(new Year(2027), new Year(2026)->next());
        self::assertEquals(new Year(6), new Year(5)->next());
    }

    #[Test]
    public function previous_works(): void
    {
        // -- Act & Assert
        self::assertEquals(new Year(2025), new Year(2026)->previous());
        self::assertEquals(new Year(99), new Year(100)->previous());
    }
}
