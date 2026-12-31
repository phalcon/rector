<?php

namespace App\Report;

use App\ClockInterface;

final class Report
{
    public function __construct(private ClockInterface $clock)
    {
    }
}

?>
