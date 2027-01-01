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

use PHPStan\Type\ArrayType;
use PHPStan\Type\MixedType;
use PHPStan\Type\StringType;
use PHPStan\Type\UnionType;
use Rector\Config\RectorConfig;
use Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddParamTypeDeclaration;

/**
 * https://github.com/phalcon/cphalcon/issues/17912
 */
return RectorConfig::configure()
    ->withConfiguredRule(AddParamTypeDeclarationRector::class, [
        // For the classes that replace the method. The new method also accepts
        // a string.
        new AddParamTypeDeclaration(
            'Phalcon\Translate\Adapter\Gettext',
            'setLocale',
            1,
            new UnionType([new ArrayType(new MixedType(), new MixedType()), new StringType()])
        ),
    ]);
