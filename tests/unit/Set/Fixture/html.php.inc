<?php

namespace App;

use Phalcon\Html\TagFactory;

final class Links
{
    public function __construct(private TagFactory $tag)
    {
    }

    public function getLink(): object
    {
        return $this->tag->newInstance('a');
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Html\TagFactory;

final class Links
{
    public function __construct(private \Phalcon\Html\TagLocator $tag)
    {
    }

    public function getLink(): object
    {
        return $this->tag->getInstance('a');
    }
}

?>
