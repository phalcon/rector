<?php

declare(strict_types=1);

namespace App\Controllers;

use Phalcon\Mvc\Controller;
use Phalcon\Support\HelperFactory;

final class SupportController extends Controller
{
    public function indexAction(): void
    {
        $factory = new HelperFactory();

        $this->view->setVar('lower', $factory->newInstance('lower')('PHALCON'));
        $this->view->setVar('title', $this->helper->ucwords('phalcon'));
        $this->view->setVar('upper', $this->helper->newInstance('upper')('phalcon'));
    }
}
