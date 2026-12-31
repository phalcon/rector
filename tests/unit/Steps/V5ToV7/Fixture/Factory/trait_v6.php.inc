<?php

namespace App;

use Phalcon\Support\Traits\ConfigTrait;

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
-----
<?php

namespace App;

use Phalcon\Support\Traits\ConfigTrait;

final class ReportFactory
{
    use \Phalcon\Factory\Traits\ConfigTrait;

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
