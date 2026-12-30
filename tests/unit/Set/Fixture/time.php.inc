<?php

namespace App;

use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    public function __construct(private ClockInterface $clock)
    {
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    public function __construct(private \Phalcon\Contracts\Time\Clock\Clock $clock)
    {
    }
}

?>
