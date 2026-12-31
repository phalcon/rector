<?php

namespace App;

use App\Traits\ConfigTrait;

final class ReportFactory
{
    use ConfigTrait;

    public function load(mixed $config): array
    {
        return $this->checkConfig($config);
    }

    protected function getExceptionClass(): string
    {
        return \InvalidArgumentException::class;
    }
}

?>
