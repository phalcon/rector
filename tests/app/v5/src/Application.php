<?php

declare(strict_types=1);

namespace App;

use App\Providers\ClockProvider;
use App\Providers\DispatcherProvider;
use App\Providers\LoggerProvider;
use App\Providers\ViewProvider;
use Phalcon\Di\FactoryDefault;
use Phalcon\Mvc\Application as MvcApplication;

final class Application
{
    public function __construct(private readonly string $rootPath)
    {
    }

    public function run(string $uri): string
    {
        $container = new FactoryDefault();
        $container->register(new ClockProvider());
        $container->register(new DispatcherProvider());
        $container->register(new LoggerProvider());
        $container->register(new ViewProvider($this->rootPath));

        return (new MvcApplication($container))->handle($uri)->getContent();
    }
}
