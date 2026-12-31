<?php

declare(strict_types=1);

use App\Application;
use Phalcon\Autoload\Loader;

$rootPath = dirname(__DIR__);

// The variable selects the version of Phalcon.
require_once getenv('PHALCON_AUTOLOAD');

$loader = new Loader();
$loader->setNamespaces(['App' => $rootPath . '/src'])->register();

echo (new Application($rootPath))->run($_SERVER['REQUEST_URI']);
