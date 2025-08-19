<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Filter;

interface FilterInterface
{
    /**
     * @param array<string, mixed> $trace
     */
    public function shouldSkip(array $trace): bool;

    public function getPriority(): int;
}
