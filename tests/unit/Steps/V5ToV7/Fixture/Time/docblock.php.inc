<?php

namespace App;

use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    /**
     * @var ClockInterface
     */
    private $clock;

    /**
     * @param ClockInterface $clock
     */
    public function setClock($clock): void
    {
        $this->clock = $clock;
    }
}

?>
-----
<?php

namespace App;

use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    /**
     * @var \Phalcon\Contracts\Time\Clock\Clock
     */
    private $clock;

    /**
     * @param \Phalcon\Contracts\Time\Clock\Clock $clock
     */
    public function setClock($clock): void
    {
        $this->clock = $clock;
    }
}

?>
