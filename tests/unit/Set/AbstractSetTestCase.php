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

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

/**
 * The folder `Fixture` has one file for each namespace. Each set must change
 * all of them.
 */
abstract class AbstractSetTestCase extends AbstractRectorTestCase
{
    /**
     * @return Iterator<array<string>>
     */
    public static function provideFiles(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__ . '/Fixture');
    }

    #[DataProvider('provideFiles')]
    public function testSet(string $filePath): void
    {
        $this->doTestFile($filePath);
    }
}
