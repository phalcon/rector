<?php

declare(strict_types=1);

namespace App;

use Phalcon\Contracts\Time\Clock\Clock;
use DateTimeZone;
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
        return parent::newInstance('app-' . $name, $adapters, $timezone);
    }
}
