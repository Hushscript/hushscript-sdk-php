<?php

declare(strict_types=1);

namespace Hushscript;

final class SystemClock implements Clock
{
    #[\Override]
    public function now(): float
    {
        return hrtime(true) / 1_000_000_000;
    }

    #[\Override]
    public function sleep(float $seconds): void
    {
        if ($seconds > 0) {
            usleep((int) ceil($seconds * 1_000_000));
        }
    }
}
