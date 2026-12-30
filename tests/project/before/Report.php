<?php

declare(strict_types=1);

namespace App;

use Phalcon\Di\DiInterface;
use Phalcon\Time\Clock\ClockInterface;

final class Report
{
    /**
     * @var ClockInterface
     */
    private $clock;

    public function __construct(ClockInterface $clock)
    {
        $this->clock = $clock;
    }

    public static function fromContainer(DiInterface $container): self
    {
        return new self($container->get(ClockInterface::class));
    }

    public function getTitle(): string
    {
        return 'Report of ' . $this->clock->now()->format('Y-m-d');
    }
}
