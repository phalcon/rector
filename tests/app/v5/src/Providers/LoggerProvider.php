<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\AppLoggerFactory;
use Phalcon\Di\DiInterface;
use Phalcon\Di\ServiceProviderInterface;
use Phalcon\Logger\Adapter\Noop;
use Phalcon\Logger\AdapterFactory;
use Phalcon\Logger\Logger;

final class LoggerProvider implements ServiceProviderInterface
{
    public function register(DiInterface $container): void
    {
        $container->setShared('logger', function (): Logger {
            return (new AppLoggerFactory(new AdapterFactory()))->newInstance('main', ['noop' => new Noop()]);
        });
    }
}
