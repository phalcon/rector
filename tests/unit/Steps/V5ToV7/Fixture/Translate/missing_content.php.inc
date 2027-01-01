<?php

namespace App;

use Phalcon\Translate\Adapter\NativeArray;
use Phalcon\Translate\Exceptions\MissingContent;
use Phalcon\Translate\InterpolatorFactory;

final class Labels
{
    public function create(array $options): ?NativeArray
    {
        try {
            return new NativeArray(new InterpolatorFactory(), $options);
        } catch (MissingContent) {
            return null;
        }
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Translate\Adapter\NativeArray;
use Phalcon\Translate\Exceptions\MissingContent;
use Phalcon\Translate\InterpolatorFactory;

final class Labels
{
    public function create(array $options): ?NativeArray
    {
        try {
            return new NativeArray(new InterpolatorFactory(), $options);
        } catch (\Phalcon\Translate\Exceptions\MissingRequiredParameter) {
            return null;
        }
    }
}

?>
