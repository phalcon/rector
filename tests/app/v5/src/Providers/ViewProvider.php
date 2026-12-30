<?php

declare(strict_types=1);

namespace App\Providers;

use Phalcon\Di\DiInterface;
use Phalcon\Di\ServiceProviderInterface;
use Phalcon\Mvc\View;
use Phalcon\Mvc\View\Engine\Volt;

final class ViewProvider implements ServiceProviderInterface
{
    public function __construct(private readonly string $rootPath)
    {
    }

    public function register(DiInterface $container): void
    {
        $rootPath = $this->rootPath;

        $container->setShared('view', function () use ($container, $rootPath): View {
            $view = new View();
            $view->setViewsDir($rootPath . '/views/');
            $view->registerEngines([
                '.volt' => function (View $view) use ($container, $rootPath): Volt {
                    $volt = new Volt($view, $container);
                    $volt->setOptions(['always' => true, 'path' => $rootPath . '/var/cache/']);

                    return $volt;
                },
            ]);

            return $view;
        });
    }
}
