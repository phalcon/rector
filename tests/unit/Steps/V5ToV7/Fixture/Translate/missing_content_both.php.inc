<?php

namespace App;

use Phalcon\Translate\Adapter\AdapterInterface;
use Phalcon\Translate\Exceptions\MissingContent;
use Phalcon\Translate\Exceptions\MissingRequiredParameter;
use Phalcon\Translate\TranslateFactory;

final class Labels
{
    public function create(TranslateFactory $factory, string $name): ?AdapterInterface
    {
        try {
            return $factory->newInstance($name);
        } catch (MissingContent | MissingRequiredParameter) {
            return null;
        }
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Translate\Adapter\AdapterInterface;
use Phalcon\Translate\Exceptions\MissingContent;
use Phalcon\Translate\Exceptions\MissingRequiredParameter;
use Phalcon\Translate\TranslateFactory;

final class Labels
{
    public function create(TranslateFactory $factory, string $name): ?\Phalcon\Contracts\Translate\Translator
    {
        try {
            return $factory->newInstance($name);
        } catch (\Phalcon\Translate\Exceptions\MissingRequiredParameter | MissingRequiredParameter) {
            return null;
        }
    }
}

?>
