<?php

declare(strict_types=1);

namespace App\Services;

use InvalidArgumentException;
use Phalcon\Support\Traits\ConfigTrait;

final class ReportFactory
{
    use ConfigTrait;

    public function load(mixed $config): string
    {
        $config = $this->checkConfig($config);
        $config = $this->checkConfigElement($config, 'report');

        return 'report-' . $config['report'];
    }

    protected function getExceptionClass(): string
    {
        return InvalidArgumentException::class;
    }
}
