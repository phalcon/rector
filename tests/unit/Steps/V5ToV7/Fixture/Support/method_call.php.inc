<?php

namespace App;

use Phalcon\Support\HelperFactory;

final class Report
{
    public function __construct(private HelperFactory $helper)
    {
    }

    public function getTitle(string $text): string
    {
        $upper = $this->helper->newInstance('upper');
        $lower = (new HelperFactory())->newInstance('lower');

        return $upper($text) . $lower($text) . $this->helper->camelize($text);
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

    public function getTitle(string $text): string
    {
        $upper = $this->helper->getInstance('upper');
        $lower = (new \Phalcon\Support\HelperLocator())->getInstance('lower');

        return $upper($text) . $lower($text) . $this->helper->camelize($text);
    }
}

?>
