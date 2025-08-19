<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Filter\Strategy;

use MonologExceptionOrigin\Filter\FilterInterface;

class ClassFilter implements FilterInterface
{
    /**
     * @var string[]
     */
    private array $classes;

    /**
     * @param string[] $classes
     */
    public function __construct(array $classes = [])
    {
        $this->classes = $classes;
    }

    /**
     * @param array<string, mixed> $trace
     */
    public function shouldSkip(array $trace): bool
    {
        if (! isset($trace['class']) || ! is_string($trace['class'])) {
            return false;
        }

        foreach ($this->classes as $class) {
            if (str_contains($trace['class'], $class)) {
                return true;
            }
        }

        return false;
    }

    public function getPriority(): int
    {
        return 70;
    }
}
