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
use PHPUnit\Framework\TestCase;
use ReflectionClass;

use function basename;
use function dirname;
use function file_get_contents;
use function glob;
use function preg_match_all;
use function realpath;

final class PhalconSetListTest extends TestCase
{
    public function testConstantsPointToSetFiles(): void
    {
        $directory = dirname(__DIR__, 3) . '/config/sets/';
        $expected  = [
            'V5_TO_V7' => $directory . 'v5-to-v7.php',
            'V5_TO_V8' => $directory . 'v5-to-v8.php',
            'V6_TO_V7' => $directory . 'v6-to-v7.php',
            'V6_TO_V8' => $directory . 'v6-to-v8.php',
        ];

        $actual = [];
        foreach ((new ReflectionClass(PhalconSetList::class))->getConstants() as $name => $path) {
            $this->assertIsString($path);
            $this->assertFileExists($path);

            $actual[$name] = realpath($path);
        }

        $this->assertSame($expected, $actual);
    }

    /**
     * A namespace file that is not in its step does nothing, and gives no
     * error.
     */
    public function testStepsLoadAllNamespaceFiles(): void
    {
        $steps = (array) glob(dirname(__DIR__, 3) . '/config/steps/*.php');

        $this->assertNotEmpty($steps);

        foreach ($steps as $step) {
            $name     = basename((string) $step, '.php');
            $expected = [];
            foreach ((array) glob(dirname((string) $step) . '/' . $name . '/*.php') as $file) {
                $expected[] = basename((string) $file);
            }

            preg_match_all(
                "#__DIR__ \. '/" . $name . "/([^']+)'#",
                (string) file_get_contents((string) $step),
                $matches
            );

            $this->assertSame($expected, $matches[1]);
        }
    }
}
