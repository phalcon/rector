<?php

declare(strict_types=1);

namespace App;

use DateTimeImmutable;
use Phalcon\Time\Clock\ClockInterface;

final class AppClock implements ClockInterface
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2026-01-01 12:00:00');
    }
}
