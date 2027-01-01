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

use Rector\Config\RectorConfig;

/**
 * The changes of the API from v5 to v7, with one file for each namespace.
 *
 * v6 has the API of v5, and v8 has the API of v7. Thus this step is correct
 * for all upgrades between them.
 */
return RectorConfig::configure()
    ->withSets([
        __DIR__ . '/v5-to-v7/annotations.php',
        __DIR__ . '/v5-to-v7/factory.php',
        __DIR__ . '/v5-to-v7/html.php',
        __DIR__ . '/v5-to-v7/logger.php',
        __DIR__ . '/v5-to-v7/support.php',
        __DIR__ . '/v5-to-v7/time.php',
        __DIR__ . '/v5-to-v7/translate.php',
    ]);
