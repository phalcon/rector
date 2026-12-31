<?php

namespace App;

use Phalcon\Annotations\Adapter\Memory;
use Phalcon\Annotations\AnnotationsFactory;

final class AppAnnotationsFactory extends AnnotationsFactory
{
    public function load($config): Memory
    {
        return parent::load($config);
    }
}

?>
