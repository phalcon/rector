<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AppGettext;
use Phalcon\Mvc\Controller;

final class TranslateController extends Controller
{
    /**
     * PHP compares the methods of the two classes when it loads the child. The
     * page does not create the object, because that needs the gettext extension.
     */
    public function indexAction(): void
    {
        $this->view->setVar('parent', get_parent_class(AppGettext::class));
    }
}
