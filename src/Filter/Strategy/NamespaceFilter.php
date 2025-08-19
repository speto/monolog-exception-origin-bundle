<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Filter\Strategy;

use MonologExceptionOrigin\Filter\FilterInterface;

class NamespaceFilter implements FilterInterface
{
    /**
     * @var string[]
     */
    private array $namespaces;

    /**
     * @param string[] $namespaces
     */
    public function __construct(array $namespaces = [])
    {
        $this->namespaces = $namespaces;
    }

    /**
     * @param array<string, mixed> $trace
     */
    public function shouldSkip(array $trace): bool
    {
        if (! isset($trace['class']) || ! is_string($trace['class'])) {
            return false;
        }

        foreach ($this->namespaces as $namespace) {
            if (str_starts_with($trace['class'], $namespace)) {
                return true;
            }
        }

        return false;
    }

    public function getPriority(): int
    {
        return 60;
    }
}
