<?php

declare(strict_types=1);

namespace DragonCode\RequestTracker;

use Ramsey\Uuid\UuidFactory;

class TrackerUuid
{
    public function __construct(
        protected UuidFactory $factory = new UuidFactory,
    ) {}

    public static function get(): string
    {
        return (new static)->generate();
    }

    public function generate(): string
    {
        return $this->factory->uuid7()->toString();
    }
}
