<?php

namespace App;

use Phalcon\Annotations\AnnotationsFactory;

final class AppAnnotationsFactory extends AnnotationsFactory
{
    public function load($config)
    {
        return parent::load($config);
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Annotations\AnnotationsFactory;

final class AppAnnotationsFactory extends AnnotationsFactory
{
    public function load($config): \Phalcon\Annotations\Adapter\AdapterInterface
    {
        return parent::load($config);
    }
}

?>
