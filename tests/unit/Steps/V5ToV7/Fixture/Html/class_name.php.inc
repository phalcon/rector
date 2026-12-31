<?php

namespace App;

use Phalcon\Html\Escaper;
use Phalcon\Html\TagFactory;

final class Menu
{
    public function __construct(private TagFactory $tag)
    {
    }

    public function getTag(): TagFactory
    {
        return new TagFactory(new Escaper());
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Html\Escaper;
use Phalcon\Html\TagFactory;

final class Menu
{
    public function __construct(private \Phalcon\Html\TagLocator $tag)
    {
    }

    public function getTag(): \Phalcon\Html\TagLocator
    {
        return new \Phalcon\Html\TagLocator(new Escaper());
    }
}

?>
