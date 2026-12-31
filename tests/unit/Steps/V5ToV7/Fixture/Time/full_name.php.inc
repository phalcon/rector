<?php

namespace App;

final class Report
{
    public function __construct(private \Phalcon\Time\Clock\ClockInterface $clock)
    {
    }
}

?>
-----
<?php

namespace App;

final class Report
{
    public function __construct(private \Phalcon\Contracts\Time\Clock\Clock $clock)
    {
    }
}

?>
