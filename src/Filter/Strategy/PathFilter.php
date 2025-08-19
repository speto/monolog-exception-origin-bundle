<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Filter\Strategy;

use MonologExceptionOrigin\Filter\FilterInterface;

class PathFilter implements FilterInterface
{
    /**
     * @var string[]
     */
    private array $paths;

    /**
     * @param string[] $paths
     */
    public function __construct(array $paths = [])
    {
        $this->paths = $paths;
    }

    /**
     * @param array<string, mixed> $trace
     */
    public function shouldSkip(array $trace): bool
    {
        if (! isset($trace['file']) || ! is_string($trace['file'])) {
            return false;
        }

        foreach ($this->paths as $path) {
            if (str_contains($trace['file'], $path)) {
                return true;
            }
        }

        return false;
    }

    public function getPriority(): int
    {
        return 50;
    }
}
