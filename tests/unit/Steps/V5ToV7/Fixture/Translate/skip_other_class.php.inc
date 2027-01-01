<?php

namespace App;

final class LocaleReader
{
    public function getLocale(): false|string
    {
        return setlocale(LC_ALL, '0');
    }

    public function setLocale(int $category, array $localeArray = []): false|string
    {
        return setlocale($category, $localeArray);
    }
}

?>
