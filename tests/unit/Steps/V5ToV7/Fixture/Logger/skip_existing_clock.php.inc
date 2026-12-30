<?php

namespace App;

use DateTimeZone;
use Phalcon\Contracts\Time\Clock\Clock;
use Phalcon\Logger\Logger;
use Phalcon\Logger\LoggerFactory;

final class AppLoggerFactory extends LoggerFactory
{
    public function newInstance(
        string $name,
        array $adapters = [],
        ?DateTimeZone $timezone = null,
        ?Clock $clock = null
    ): Logger {
        return new Logger('app-' . $name, $adapters, $timezone, $clock);
    }
}

?>
