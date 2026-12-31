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

use PHPStan\Type\ObjectWithoutClassType;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Renaming\ValueObject\MethodCallRename;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddReturnTypeDeclaration;

/**
 * https://github.com/phalcon/cphalcon/issues/17892
 */
return RectorConfig::configure()
    ->withConfiguredRule(AddReturnTypeDeclarationRector::class, [
        // For the classes that replace the method. The new method has this
        // return type, and the old one has none.
        new AddReturnTypeDeclaration(
            'Phalcon\Support\HelperFactory',
            'newInstance',
            new ObjectWithoutClassType()
        ),
    ])
    ->withConfiguredRule(RenameMethodRector::class, [
        new MethodCallRename('Phalcon\Support\HelperFactory', 'newInstance', 'getInstance'),
    ])
    ->withConfiguredRule(RenameClassRector::class, [
        'Phalcon\Support\HelperFactory' => 'Phalcon\Support\HelperLocator',
    ]);
