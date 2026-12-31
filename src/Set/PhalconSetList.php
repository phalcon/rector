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

namespace Phalcon\Rector\Set;

/**
 * The upgrades. Give one of them to `withSets()` in the `rector.php` file of
 * your project.
 */
final class PhalconSetList
{
    public const V5_TO_V7 = __DIR__ . '/../../config/sets/v5-to-v7.php';

    public const V5_TO_V8 = __DIR__ . '/../../config/sets/v5-to-v8.php';

    public const V6_TO_V7 = __DIR__ . '/../../config/sets/v6-to-v7.php';

    public const V6_TO_V8 = __DIR__ . '/../../config/sets/v6-to-v8.php';
}
