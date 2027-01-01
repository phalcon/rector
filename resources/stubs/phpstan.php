<?php

/**
 * This file is part of the Phalcon Rector.
 *
 * (c) Phalcon Team <team@phalcon.io>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

/**
 * Only for Mago, which cannot read the classes in "phpstan.phar". Nothing
 * loads this file. Add the types here that the rules use.
 */

declare(strict_types=1);

namespace PHPStan\Type;

interface Type
{
}

class ArrayType implements Type
{
    public function __construct(Type $keyType, Type $itemType)
    {
    }
}

class MixedType implements Type
{
}

class NullType implements Type
{
}

class ObjectType implements Type
{
    public function __construct(string $className)
    {
    }
}

class ObjectWithoutClassType implements Type
{
}

class StringType implements Type
{
}

class UnionType implements Type
{
    /**
     * @param list<Type> $types
     */
    public function __construct(array $types)
    {
    }
}
