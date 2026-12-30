<?php

declare(strict_types=1);

namespace App;

use Phalcon\Contracts\Time\Clock\Clock;
use Phalcon\Di\DiInterface;

final class Report
{
    /**
     * @var \Phalcon\Contracts\Time\Clock\Clock
     */
    private $clock;

    public function __construct(Clock $clock)
    {
        $this->clock = $clock;
    }

    public static function fromContainer(DiInterface $container): self
    {
        return new self($container->get(Clock::class));
    }

    public function getTitle(): string
    {
        return 'Report of ' . $this->clock->now()->format('Y-m-d');
    }
}
