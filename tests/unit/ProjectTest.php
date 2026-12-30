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

namespace Phalcon\Rector\Tests\Unit;

use PHPUnit\Framework\TestCase;

use function array_map;
use function basename;
use function copy;
use function dirname;
use function escapeshellarg;
use function exec;
use function glob;
use function implode;
use function is_dir;
use function mkdir;

use const PHP_BINARY;
use const PHP_EOL;

/**
 * Runs the real program on a small project, with the configuration that the
 * guide recommends.
 */
final class ProjectTest extends TestCase
{
    private string $project;

    private string $root;

    protected function setUp(): void
    {
        $this->root    = dirname(__DIR__, 2);
        $this->project = $this->root . '/tests/_output/project';

        if (!is_dir($this->project)) {
            mkdir($this->project);
        }

        foreach ($this->files('before') as $file) {
            copy($this->root . '/tests/project/before/' . $file, $this->project . '/' . $file);
        }
    }

    public function testRectorUpgradesProject(): void
    {
        $files = $this->files('after');

        $this->assertNotEmpty($files);
        $this->assertSame($files, $this->files('before'));

        $this->runRector();

        foreach ($files as $file) {
            $this->assertFileEquals(
                $this->root . '/tests/project/after/' . $file,
                $this->project . '/' . $file
            );
        }

        // The second run has nothing to change. If it has, the exit code is
        // not 0.
        $this->runRector('--dry-run');
    }

    /**
     * @return list<string>
     */
    private function files(string $folder): array
    {
        $files = glob($this->root . '/tests/project/' . $folder . '/*.php');

        return array_map(basename(...), $files === false ? [] : $files);
    }

    private function runRector(string ...$options): void
    {
        $command = [
            PHP_BINARY,
            $this->root . '/vendor/bin/rector',
            'process',
            $this->project,
            '--config',
            $this->root . '/tests/project/rector.php',
            '--clear-cache',
            ...$options,
        ];

        exec(implode(' ', array_map(escapeshellarg(...), $command)) . ' 2>&1', $output, $exitCode);

        $this->assertSame(0, $exitCode, implode(PHP_EOL, $output));
    }
}
