<?php

namespace App;

use Phalcon\Mvc\Controller;

final class MenuController extends Controller
{
    public function indexAction(): void
    {
        $this->view->setVar('link', $this->tag->newInstance('a'));
    }
}

?>
