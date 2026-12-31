<?php

namespace App;

use Phalcon\Di\DiInterface;

final class Report
{
    public function getHelper(DiInterface $di): object
    {
        return $di->get('Phalcon\Support\HelperFactory');
    }
}

?>
