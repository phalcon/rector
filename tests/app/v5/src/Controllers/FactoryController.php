<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ReportFactory;
use Phalcon\Mvc\Controller;

final class FactoryController extends Controller
{
    public function indexAction(): void
    {
        $this->view->setVar('report', (new ReportFactory())->load(['report' => 'invoices']));
    }
}
