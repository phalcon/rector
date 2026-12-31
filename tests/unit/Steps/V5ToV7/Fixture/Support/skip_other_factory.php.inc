<?php

namespace App;

use Phalcon\Encryption\Crypt\PadFactory;
use Phalcon\Storage\SerializerFactory;

final class Report
{
    public function __construct(private PadFactory $pad, private SerializerFactory $serializer)
    {
    }

    public function getObjects(): array
    {
        return [$this->pad->newInstance('pkcs7'), $this->serializer->newInstance('json')];
    }
}

?>
