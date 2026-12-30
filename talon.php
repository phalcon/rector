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

return [
    // The default of PCOV is only the folder "src", but the rules are in
    // "config".
    'php'    => ['pcov.directory=' . __DIR__],
    'suites' => [
        'app'  => ['config' => 'resources/phpunit.app.xml'],
        'unit' => ['config' => 'resources/phpunit.xml.dist'],
    ],
];
