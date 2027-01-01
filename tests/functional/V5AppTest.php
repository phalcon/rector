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

namespace Phalcon\Rector\Tests\Functional;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

use function array_map;
use function dirname;
use function escapeshellarg;
use function exec;
use function implode;

use const PHP_BINARY;
use const PHP_EOL;

/**
 * Upgrades the application in "tests/app/v5" with the real program, and opens
 * its pages before and after the upgrade.
 */
final class V5AppTest extends TestCase
{
    private const OLD_ON_V6 = 'old-on-v6';

    private const OLD_ON_V8 = 'old-on-v8';

    private const UPGRADED_ON_V8 = 'upgraded-on-v8';

    public static function setUpBeforeClass(): void
    {
        $source = self::root() . '/tests/app/v5';
        $output = self::root() . '/tests/_output/app';

        self::execute(['rm', '-rf', $output]);
        self::execute(['mkdir', $output]);

        foreach ([self::OLD_ON_V6, self::OLD_ON_V8, self::UPGRADED_ON_V8] as $copy) {
            self::assertSucceeds(self::execute(['cp', '-R', $source, $output . '/' . $copy]));
        }

        self::assertSucceeds(self::rector());
    }

    /**
     * Each page uses the old forms of one namespace.
     *
     * @return array<string, array{string, string}>
     */
    public static function pages(): array
    {
        return [
            'annotations' => ['/annotations', 'Adapter: Phalcon\Annotations\Adapter\Memory'],
            'factory'     => ['/factory', 'Factory: report-invoices'],
            'html'        => ['/html', 'Tags: <strong>Phalcon</strong> <input type="text"'],
            'logger'      => ['/logger', 'Logger: app-main'],
            'support'     => ['/support', 'Helpers: PHALCON phalcon Phalcon'],
            'time'        => ['/time', 'Now: 2026-12-30 12:00:00'],
            'translate'   => ['/translate', 'Parent: Phalcon\Translate\Adapter\Gettext, found: yes, missing: yes'],
        ];
    }

    /**
     * @param array{exitCode: int, output: string} $result
     */
    private static function assertSucceeds(array $result): void
    {
        self::assertSame(0, $result['exitCode'], $result['output']);
    }

    /**
     * @param array<string> $command
     *
     * @return array{exitCode: int, output: string}
     */
    private static function execute(array $command): array
    {
        exec(implode(' ', array_map(escapeshellarg(...), $command)) . ' 2>&1', $output, $exitCode);

        return ['exitCode' => $exitCode, 'output' => implode(PHP_EOL, $output)];
    }

    /**
     * Opens a page in its own process, because v6 and v8 have the same class
     * names. All errors are in the output, also the deprecations.
     *
     * @return array{exitCode: int, output: string}
     */
    private static function open(string $copy, string $uri): array
    {
        $vendor = $copy === self::OLD_ON_V6 ? '/vendor' : '/resources/targets/v8/vendor';

        return self::execute([
            'env',
            'PHALCON_AUTOLOAD=' . self::root() . $vendor . '/autoload.php',
            'REQUEST_URI=' . $uri,
            PHP_BINARY,
            '-d',
            'display_errors=1',
            '-d',
            'error_reporting=-1',
            self::root() . '/tests/_output/app/' . $copy . '/public/index.php',
        ]);
    }

    /**
     * @return array{exitCode: int, output: string}
     */
    private static function rector(string ...$options): array
    {
        return self::execute([
            PHP_BINARY,
            self::root() . '/vendor/bin/rector',
            'process',
            self::root() . '/tests/_output/app/' . self::UPGRADED_ON_V8,
            '--config',
            self::root() . '/tests/app/rector.php',
            '--clear-cache',
            ...$options,
        ]);
    }

    private static function root(): string
    {
        return dirname(__DIR__, 2);
    }

    #[DataProvider('pages')]
    public function testOldPageRunsOnV6(string $uri, string $text): void
    {
        $page = self::open(self::OLD_ON_V6, $uri);

        self::assertSucceeds($page);
        $this->assertStringContainsString($text, $page['output']);
    }

    /**
     * If the old page also runs on v8, it does not test a rule.
     */
    #[DataProvider('pages')]
    public function testOldPageStopsOnV8(string $uri): void
    {
        $page = self::open(self::OLD_ON_V8, $uri);

        $this->assertSame(255, $page['exitCode'], $page['output']);
    }

    public function testSecondRunChangesNothing(): void
    {
        self::assertSucceeds(self::rector('--dry-run'));
    }

    #[DataProvider('pages')]
    public function testUpgradedPageRunsOnV8(string $uri): void
    {
        $page = self::open(self::UPGRADED_ON_V8, $uri);

        self::assertSucceeds($page);
        $this->assertSame(self::open(self::OLD_ON_V6, $uri)['output'], $page['output']);
    }
}
