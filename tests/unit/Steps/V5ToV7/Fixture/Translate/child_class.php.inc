<?php

namespace App;

use Phalcon\Translate\Adapter\Gettext;

final class AppGettext extends Gettext
{
    public function setLocale(int $category, array $localeArray = []): false|string
    {
        return parent::setLocale($category, $localeArray);
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Translate\Adapter\Gettext;

final class AppGettext extends Gettext
{
    public function setLocale(int $category, array|string $localeArray = []): false|string
    {
        return parent::setLocale($category, $localeArray);
    }
}

?>
