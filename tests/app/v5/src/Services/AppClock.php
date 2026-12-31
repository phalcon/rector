<?php

declare(strict_types=1);

namespace App\Services;

use DateTimeImmutable;
use Phalcon\Time\Clock\ClockInterface;

final class AppClock implements ClockInterface
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2026-12-30 12:00:00');
    }
}
