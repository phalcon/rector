<?php

namespace App;

use Phalcon\Storage\Adapter\AdapterInterface;

final class Labels
{
    public function find(AdapterInterface $storage, \ArrayAccess $list, $unknown): bool
    {
        return $storage->exists('hi') || $list->exists('hi') || $unknown->exists('hi');
    }
}
