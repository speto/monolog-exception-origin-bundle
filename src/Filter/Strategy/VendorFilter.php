<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Filter\Strategy;

use MonologExceptionOrigin\Filter\FilterInterface;

class VendorFilter implements FilterInterface
{
    /**
     * @var string[]
     */
    private array $vendorPaths;

    /**
     * @param string[] $vendorPaths
     */
    public function __construct(array $vendorPaths = ['vendor/', '/vendor/'])
    {
        $this->vendorPaths = $vendorPaths;
    }

    /**
     * @param array<string, mixed> $trace
     */
    public function shouldSkip(array $trace): bool
    {
        if (! isset($trace['file']) || ! is_string($trace['file'])) {
            return false;
        }

        foreach ($this->vendorPaths as $vendorPath) {
            if (str_contains($trace['file'], $vendorPath)) {
                return true;
            }
        }

        return false;
    }

    public function getPriority(): int
    {
        return 80;
    }
}
