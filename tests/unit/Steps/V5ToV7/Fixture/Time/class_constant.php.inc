<?php

namespace App;

use Phalcon\Di\DiInterface;
use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    public function getClock(DiInterface $di): object
    {
        return $di->get(ClockInterface::class);
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Di\DiInterface;
use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    public function getClock(DiInterface $di): object
    {
        return $di->get(\Phalcon\Contracts\Time\Clock\Clock::class);
    }
}

?>
