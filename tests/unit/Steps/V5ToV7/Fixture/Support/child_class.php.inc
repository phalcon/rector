<?php

namespace App;

use Phalcon\Support\HelperFactory;

final class AppHelperFactory extends HelperFactory
{
    public function newInstance(string $name)
    {
        return new \stdClass();
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Support\HelperFactory;

final class AppHelperFactory extends \Phalcon\Support\HelperLocator
{
    public function getInstance(string $name): object
    {
        return new \stdClass();
    }
}

?>
