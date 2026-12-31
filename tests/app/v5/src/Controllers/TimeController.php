<?php

declare(strict_types=1);

namespace App\Controllers;

use Phalcon\Mvc\Controller;
use Phalcon\Time\Clock\ClockInterface;

final class TimeController extends Controller
{
    public function indexAction(): void
    {
        /** @var ClockInterface $clock */
        $clock = $this->getDI()->get(ClockInterface::class);

        $this->view->setVar('now', $clock->now()->format('Y-m-d H:i:s'));
    }
}
