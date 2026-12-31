<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\AppAnnotationsFactory;
use Phalcon\Mvc\Controller;

final class AnnotationsController extends Controller
{
    public function indexAction(): void
    {
        $adapter = (new AppAnnotationsFactory())->load(['adapter' => 'memory']);

        $this->view->setVar('adapter', $adapter::class);
    }
}
