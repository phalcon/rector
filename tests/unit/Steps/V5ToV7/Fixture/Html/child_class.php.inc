<?php

namespace App;

use Phalcon\Html\TagFactory;

final class AppTagFactory extends TagFactory
{
    public function newInstance(string $name): mixed
    {
        return new \stdClass();
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Html\TagFactory;

final class AppTagFactory extends \Phalcon\Html\TagLocator
{
    public function getInstance(string $name): object
    {
        return new \stdClass();
    }
}

?>
