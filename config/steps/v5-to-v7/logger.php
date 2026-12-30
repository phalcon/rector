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

use PHPStan\Type\NullType;
use PHPStan\Type\ObjectType;
use PHPStan\Type\UnionType;
use Rector\Arguments\NodeAnalyzer\ArgumentAddingScope;
use Rector\Arguments\Rector\ClassMethod\ArgumentAdderRector;
use Rector\Arguments\ValueObject\ArgumentAdder;
use Rector\Config\RectorConfig;

return RectorConfig::configure()
    ->withConfiguredRule(ArgumentAdderRector::class, [
        // Only for the classes that replace the method. The calls are correct
        // without the new parameter.
        // https://github.com/phalcon/cphalcon/issues/17881
        new ArgumentAdder(
            'Phalcon\Logger\LoggerFactory',
            'newInstance',
            3,
            'clock',
            null,
            new UnionType([new ObjectType('Phalcon\Contracts\Time\Clock\Clock'), new NullType()]),
            ArgumentAddingScope::SCOPE_CLASS_METHOD
        ),
    ]);
