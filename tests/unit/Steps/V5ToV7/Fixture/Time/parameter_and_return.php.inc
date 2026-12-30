<?php

namespace App;

use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    private ?ClockInterface $clock;

    public function __construct(?ClockInterface $clock = null)
    {
        $this->clock = $clock;
    }

    public function getClock(): ?ClockInterface
    {
        return $this->clock;
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    private ?\Phalcon\Contracts\Time\Clock\Clock $clock;

    public function __construct(?\Phalcon\Contracts\Time\Clock\Clock $clock = null)
    {
        $this->clock = $clock;
    }

    public function getClock(): ?\Phalcon\Contracts\Time\Clock\Clock
    {
        return $this->clock;
    }
}

?>
