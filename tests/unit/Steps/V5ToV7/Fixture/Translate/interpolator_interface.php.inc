<?php

namespace App;

use Phalcon\Translate\Interpolator\InterpolatorInterface;

final class Upper implements InterpolatorInterface
{
    public function replacePlaceholders(string $translation, array $placeholders = []): string
    {
        return strtoupper($translation);
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Translate\Interpolator\InterpolatorInterface;

final class Upper implements \Phalcon\Contracts\Translate\Interpolator
{
    public function replacePlaceholders(string $translation, array $placeholders = []): string
    {
        return strtoupper($translation);
    }
}

?>
