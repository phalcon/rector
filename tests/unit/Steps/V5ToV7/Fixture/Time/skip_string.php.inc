<?php

namespace App;

use Phalcon\Di\DiInterface;

final class Report
{
    public function getClock(DiInterface $di): object
    {
        return $di->get('Phalcon\Time\Clock\ClockInterface');
    }
}

?>
