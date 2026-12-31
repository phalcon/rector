<?php

namespace App;

use Phalcon\Html\EscaperFactory;

final class Menu
{
    public function __construct(private EscaperFactory $factory)
    {
    }

    public function getEscaper(): object
    {
        return $this->factory->newInstance();
    }
}

?>
