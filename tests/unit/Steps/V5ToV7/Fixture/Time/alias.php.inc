<?php

namespace App;

use Phalcon\Time\Clock\ClockInterface as PhalconClock;

final class Report
{
    public function __construct(private PhalconClock $clock)
    {
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Time\Clock\ClockInterface as PhalconClock;

final class Report
{
    public function __construct(private \Phalcon\Contracts\Time\Clock\Clock $clock)
    {
    }
}

?>
