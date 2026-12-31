<?php

declare(strict_types=1);

namespace App\Controllers;

use Phalcon\Forms\Element\Text;
use Phalcon\Forms\Form;
use Phalcon\Html\Escaper;
use Phalcon\Html\TagFactory;
use Phalcon\Mvc\Controller;

final class HtmlController extends Controller
{
    public function indexAction(): void
    {
        $factory = new TagFactory(new Escaper());
        $form    = new Form();

        $form->setTagFactory($factory);
        $form->add(new Text('name'));

        $this->view->setVar('element', $factory->newInstance('element')('strong', 'Phalcon'));
        $this->view->setVar('input', $form->render('name'));
    }
}
