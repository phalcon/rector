<?php

namespace App;

final class LocaleReader
{
    public function setLocale(int $category, array $localeArray = []): false|string
    {
        return setlocale($category, $localeArray);
    }
}

?>
