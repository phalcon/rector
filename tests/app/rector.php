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

use Phalcon\Rector\Set\PhalconSetList;
use Rector\Config\RectorConfig;

// The configuration that the guide recommends.
return RectorConfig::configure()
    ->withImportNames()
    ->withSets([PhalconSetList::V6_TO_V8]);
