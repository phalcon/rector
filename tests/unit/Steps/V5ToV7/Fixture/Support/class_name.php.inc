<?php

namespace App;

use Phalcon\Support\HelperFactory;

final class Report
{
    public function __construct(private HelperFactory $helper)
    {
    }

    public function getHelper(): HelperFactory
    {
        return new HelperFactory();
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Support\HelperFactory;

final class Report
{
    public function __construct(private \Phalcon\Support\HelperLocator $helper)
    {
    }

    public function getHelper(): \Phalcon\Support\HelperLocator
    {
        return new \Phalcon\Support\HelperLocator();
    }
}

?>
