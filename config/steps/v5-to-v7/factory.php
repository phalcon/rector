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
 * https://github.com/phalcon/cphalcon/issues/17895
 */
return RectorConfig::configure()
    ->withConfiguredRule(RenameClassRector::class, [
        // The name in v6
        'Phalcon\Support\Traits\ConfigTrait' => 'Phalcon\Factory\Traits\ConfigTrait',
        // The name in v5
        'Phalcon\Traits\Factory\ConfigTrait' => 'Phalcon\Factory\Traits\ConfigTrait',
    ]);
