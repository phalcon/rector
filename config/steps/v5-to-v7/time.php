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
use Rector\Renaming\Rector\Name\RenameClassRector;

/**
 * The names are strings, because no version of Phalcon has the two classes.
 */
return RectorConfig::configure()
    ->withConfiguredRule(RenameClassRector::class, [
        // https://github.com/phalcon/cphalcon/issues/17879
        'Phalcon\Time\Clock\ClockInterface' => 'Phalcon\Contracts\Time\Clock\Clock',
    ]);
