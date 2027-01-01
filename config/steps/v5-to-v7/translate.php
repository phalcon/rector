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
use Rector\Renaming\Rector\MethodCall\RenameMethodRector;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Renaming\ValueObject\MethodCallRename;
use Rector\TypeDeclaration\Rector\ClassMethod\AddParamTypeDeclarationRector;
use Rector\TypeDeclaration\Rector\ClassMethod\AddReturnTypeDeclarationRector;
use Rector\TypeDeclaration\ValueObject\AddParamTypeDeclaration;
use Rector\TypeDeclaration\ValueObject\AddReturnTypeDeclaration;

return RectorConfig::configure()
    ->withConfiguredRule(AddParamTypeDeclarationRector::class, [
        // https://github.com/phalcon/cphalcon/issues/17912
        // For the classes that replace the method. The new method also accepts
        // a string.
        new AddParamTypeDeclaration(
            'Phalcon\Translate\Adapter\Gettext',
            'setLocale',
            1,
            new UnionType([new ArrayType(new MixedType(), new MixedType()), new StringType()])
        ),
    ])
    ->withConfiguredRule(AddReturnTypeDeclarationRector::class, [
        // https://github.com/phalcon/cphalcon/issues/17916
        // For the classes that replace the methods. The old return type
        // `false|string` is a fatal error with the new parent.
        new AddReturnTypeDeclaration('Phalcon\Translate\Adapter\Gettext', 'getLocale', new StringType()),
        new AddReturnTypeDeclaration('Phalcon\Translate\Adapter\Gettext', 'setLocale', new StringType()),
    ])
    ->withConfiguredRule(RenameMethodRector::class, [
        // https://github.com/phalcon/cphalcon/issues/17914
        // The interface is for a variable with the type of the interface, for
        // example the result of the factory.
        new MethodCallRename('Phalcon\Translate\Adapter\AdapterInterface', 'exists', 'has'),
        new MethodCallRename('Phalcon\Translate\Adapter\Csv', 'exists', 'has'),
        new MethodCallRename('Phalcon\Translate\Adapter\Gettext', 'exists', 'has'),
        new MethodCallRename('Phalcon\Translate\Adapter\NativeArray', 'exists', 'has'),
    ])
    ->withConfiguredRule(RenameClassRector::class, [
        // https://github.com/phalcon/cphalcon/issues/17914
        'Phalcon\Translate\Exceptions\MissingContent' => 'Phalcon\Translate\Exceptions\MissingRequiredParameter',
        // https://github.com/phalcon/cphalcon/issues/17918
        'Phalcon\Translate\Adapter\AdapterInterface'           => 'Phalcon\Contracts\Translate\Translator',
        'Phalcon\Translate\Interpolator\InterpolatorInterface' => 'Phalcon\Contracts\Translate\Interpolator',
    ]);
