<?php

namespace App;

use DateTimeImmutable;
use Phalcon\Time\Clock\SystemClock;

final class Report
{
    public function getDate(): DateTimeImmutable
    {
        return SystemClock::fromUTC()->now();
    }
}

?>
