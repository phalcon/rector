<?php

namespace App;

use Phalcon\Support\HelperFactory;

final class Title
{
    public function __construct(private HelperFactory $helper)
    {
    }

    public function getUpper(): object
    {
        return $this->helper->newInstance('upper');
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Support\HelperFactory;

final class Title
{
    public function __construct(private \Phalcon\Support\HelperLocator $helper)
    {
    }

    public function getUpper(): object
    {
        return $this->helper->getInstance('upper');
    }
}

?>
