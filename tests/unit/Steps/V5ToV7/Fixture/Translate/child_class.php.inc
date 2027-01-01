<?php

namespace App;

use Phalcon\Translate\Adapter\Gettext;

final class AppGettext extends Gettext
{
    public function getLocale(): false|string
    {
        return parent::getLocale();
    }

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
    public function getLocale(): string
    {
        return parent::getLocale();
    }

    public function setLocale(int $category, array|string $localeArray = []): string
    {
        return parent::setLocale($category, $localeArray);
    }
}

?>
