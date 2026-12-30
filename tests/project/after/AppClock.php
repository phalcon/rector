<?php

declare(strict_types=1);

namespace App;

use Phalcon\Contracts\Time\Clock\Clock;
use DateTimeImmutable;

final class AppClock implements Clock
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2026-01-01 12:00:00');
    }
}
