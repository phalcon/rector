<?php

declare(strict_types=1);

namespace App\Providers;

use Phalcon\Di\DiInterface;
use Phalcon\Di\ServiceProviderInterface;
use Phalcon\Mvc\Dispatcher;

final class DispatcherProvider implements ServiceProviderInterface
{
    public function register(DiInterface $container): void
    {
        $container->setShared('dispatcher', function (): Dispatcher {
            $dispatcher = new Dispatcher();
            $dispatcher->setDefaultNamespace('App\Controllers');

            return $dispatcher;
        });
    }
}
