<?php

namespace App;

use Phalcon\Translate\Adapter\AdapterInterface;
use Phalcon\Translate\Adapter\Csv;
use Phalcon\Translate\Adapter\Gettext;
use Phalcon\Translate\Adapter\NativeArray;
use Phalcon\Translate\TranslateFactory;

final class Labels
{
    public function find(AdapterInterface $adapter, Csv $csv, Gettext $gettext, NativeArray $array): bool
    {
        return $adapter->exists('hi') || $csv->exists('hi') || $gettext->exists('hi') || $array->exists('hi');
    }

    public function findWithFactory(TranslateFactory $factory): bool
    {
        return $factory->newInstance('array', ['content' => []])->exists('hi');
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Translate\Adapter\AdapterInterface;
use Phalcon\Translate\Adapter\Csv;
use Phalcon\Translate\Adapter\Gettext;
use Phalcon\Translate\Adapter\NativeArray;
use Phalcon\Translate\TranslateFactory;

final class Labels
{
    public function find(\Phalcon\Contracts\Translate\Translator $adapter, Csv $csv, Gettext $gettext, NativeArray $array): bool
    {
        return $adapter->has('hi') || $csv->has('hi') || $gettext->has('hi') || $array->has('hi');
    }

    public function findWithFactory(TranslateFactory $factory): bool
    {
        return $factory->newInstance('array', ['content' => []])->has('hi');
    }
}

?>
