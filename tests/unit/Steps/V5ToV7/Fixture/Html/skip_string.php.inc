<?php

namespace App;

use Phalcon\Di\DiInterface;

final class Menu
{
    public function getTag(DiInterface $di): object
    {
        return $di->get('Phalcon\Html\TagFactory');
    }
}

?>
