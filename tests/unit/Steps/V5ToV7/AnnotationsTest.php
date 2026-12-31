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

namespace Phalcon\Rector\Tests\Unit\Steps\V5ToV7;

use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;
use Rector\Testing\PHPUnit\AbstractRectorTestCase;

use function dirname;

final class AnnotationsTest extends AbstractRectorTestCase
{
    /**
     * @return Iterator<array<string>>
     */
    public static function provideFiles(): Iterator
    {
        return self::yieldFilesFromDirectory(__DIR__ . '/Fixture/Annotations');
    }

    public function provideConfigFilePath(): string
    {
        return dirname(__DIR__, 4) . '/config/steps/v5-to-v7/annotations.php';
    }

    #[DataProvider('provideFiles')]
    public function testRules(string $filePath): void
    {
        $this->doTestFile($filePath);
    }
}
