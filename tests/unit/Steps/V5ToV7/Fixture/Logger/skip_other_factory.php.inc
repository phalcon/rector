<?php

namespace App\Report;

use App\LoggerFactory;

final class ReportLoggerFactory extends LoggerFactory
{
    public function newInstance(string $name, array $adapters = [], ?\DateTimeZone $timezone = null): object
    {
        return new \stdClass();
    }
}

?>
