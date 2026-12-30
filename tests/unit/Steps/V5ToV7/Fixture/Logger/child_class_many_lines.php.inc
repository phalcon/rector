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
        DateTimeZone | null $timezone = null
    ): Logger {
        return new Logger('app-' . $name, $adapters, $timezone);
    }
}

?>
-----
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
        DateTimeZone | null $timezone = null,
        ?\Phalcon\Contracts\Time\Clock\Clock $clock = null
    ): Logger {
        return new Logger('app-' . $name, $adapters, $timezone);
    }
}

?>
