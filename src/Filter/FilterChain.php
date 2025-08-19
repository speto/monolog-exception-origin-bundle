<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Filter;

class FilterChain
{
    /**
     * @var FilterInterface[]
     */
    private array $filters = [];

    public function addFilter(FilterInterface $filter): void
    {
        $this->filters[] = $filter;
        usort(
            $this->filters,
            fn (FilterInterface $a, FilterInterface $b) =>
            $b->getPriority() <=> $a->getPriority()
        );
    }

    /**
     * @param array<string, mixed> $trace
     */
    public function shouldSkip(array $trace): bool
    {
        foreach ($this->filters as $filter) {
            if ($filter->shouldSkip($trace)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return FilterInterface[]
     */
    public function getFilters(): array
    {
        return $this->filters;
    }
}
