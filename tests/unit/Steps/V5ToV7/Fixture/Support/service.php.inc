<?php

namespace App;

use Phalcon\Mvc\Controller;

final class ReportController extends Controller
{
    public function indexAction(): void
    {
        $this->view->setVar('upper', $this->helper->newInstance('upper'));
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Mvc\Controller;

final class ReportController extends Controller
{
    public function indexAction(): void
    {
        $this->view->setVar('upper', $this->helper->getInstance('upper'));
    }
}

?>
