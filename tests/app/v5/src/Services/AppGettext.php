<?php

declare(strict_types=1);

namespace App\Services;

use Phalcon\Translate\Adapter\Gettext;

final class AppGettext extends Gettext
{
    public function setLocale(int $category, array $localeArray = []): false | string
    {
        return parent::setLocale($category, $localeArray);
    }
}
