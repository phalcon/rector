<?php

namespace App;

use Phalcon\Translate\Adapter\NativeArray;

final class AppArray extends NativeArray
{
    public function exists(string $index): bool
    {
        return parent::exists(strtolower($index));
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Translate\Adapter\NativeArray;

final class AppArray extends NativeArray
{
    public function has(string $index): bool
    {
        return parent::has(strtolower($index));
    }
}

?>
