<?php

namespace App;

use DateTimeZone;
use Phalcon\Logger\Logger;
use Phalcon\Logger\LoggerFactory;

final class AppLoggerFactory extends LoggerFactory
{
    public function newInstance(
        string $name,
        array $adapters = [],
        ?DateTimeZone $timezone = null,
        string $channel = ''
    ): Logger {
        return new Logger($channel . $name, $adapters, $timezone);
    }
}

?>
