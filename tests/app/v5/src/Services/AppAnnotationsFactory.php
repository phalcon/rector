<?php

declare(strict_types=1);

namespace App\Services;

use Phalcon\Annotations\AnnotationsFactory;

final class AppAnnotationsFactory extends AnnotationsFactory
{
    public function load($config)
    {
        return parent::load($config);
    }
}
