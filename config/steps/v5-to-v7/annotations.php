<?php

/**
 * This file is part of the Phalcon Rector.
 *
 * (c) Phalcon Team <team@phalcon.io>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

use PHPStan\Type\ObjectType;
use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddReturnTypeDeclaration;

/**
 * https://github.com/phalcon/cphalcon/issues/17896
 */
return RectorConfig::configure()
    ->withConfiguredRule(AddReturnTypeDeclarationRector::class, [
        // For the classes that replace the method. The new method has this
        // return type, and the old one has none.
        new AddReturnTypeDeclaration(
            'Phalcon\Annotations\AnnotationsFactory',
            'load',
            new ObjectType('Phalcon\Annotations\Adapter\AdapterInterface')
        ),
    ]);
