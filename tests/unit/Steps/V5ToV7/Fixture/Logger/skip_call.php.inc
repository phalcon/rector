<?php

namespace App;

use Phalcon\Logger\Logger;
use Phalcon\Logger\LoggerFactory;

final class AppLoggerFactory extends LoggerFactory
{
    public function getAppLogger(): Logger
    {
        return parent::newInstance('app');
    }

    public function getMainLogger(LoggerFactory $factory): Logger
    {
        return $factory->newInstance('main');
    }
}

?>
