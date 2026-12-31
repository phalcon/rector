<?php

declare(strict_types=1);

namespace App\Controllers;

use Phalcon\Logger\Logger;
use Phalcon\Mvc\Controller;

final class LoggerController extends Controller
{
    public function indexAction(): void
    {
        /** @var Logger $logger */
        $logger = $this->getDI()->get('logger');
        $logger->info('The logger page is open');

        $this->view->setVar('name', $logger->getName());
    }
}
