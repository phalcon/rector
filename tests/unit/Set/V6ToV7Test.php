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

namespace Phalcon\Rector\Tests\Unit\Set;

use Phalcon\Rector\Set\PhalconSetList;

final class V6ToV7Test extends AbstractSetTestCase
{
    public function provideConfigFilePath(): string
    {
        return PhalconSetList::V6_TO_V7;
    }
}
