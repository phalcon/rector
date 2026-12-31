<?php

namespace App;

use DateTimeImmutable;
use Phalcon\Time\Clock\ClockInterface;

final class AppClock implements ClockInterface
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2026-01-01');
    }
}

?>
-----
<?php

namespace App;

use DateTimeImmutable;
use Phalcon\Time\Clock\ClockInterface;

final class AppClock implements \Phalcon\Contracts\Time\Clock\Clock
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2026-01-01');
    }
}

?>
