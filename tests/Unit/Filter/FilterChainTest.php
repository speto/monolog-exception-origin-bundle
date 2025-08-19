<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Tests\Unit\Filter;

use MonologExceptionOrigin\Filter\FilterChain;
use MonologExceptionOrigin\Filter\FilterInterface;
use PHPUnit\Framework\TestCase;

class FilterChainTest extends TestCase
{
    private FilterChain $filterChain;

    protected function setUp(): void
    {
        $this->filterChain = new FilterChain();
    }

    public function testEmptyFilterChainDoesNotSkip(): void
    {
        $trace = [
            'file' => '/app/src/Service.php',
            'line' => 42,
        ];

        $result = $this->filterChain->shouldSkip($trace);

        self::assertFalse($result);
    }

    public function testFilterChainSkipsWhenAnyFilterMatches(): void
    {
        $filter1 = $this->createFilter(false, 100);
        $filter2 = $this->createFilter(true, 90);
        $filter3 = $this->createFilter(false, 80);

        $this->filterChain->addFilter($filter1);
        $this->filterChain->addFilter($filter2);
        $this->filterChain->addFilter($filter3);

        $trace = [
            'file' => '/vendor/package/File.php',
            'line' => 42,
        ];

        $result = $this->filterChain->shouldSkip($trace);

        self::assertTrue($result);
    }

    public function testFilterChainDoesNotSkipWhenNoFiltersMatch(): void
    {
        $filter1 = $this->createFilter(false, 100);
        $filter2 = $this->createFilter(false, 90);

        $this->filterChain->addFilter($filter1);
        $this->filterChain->addFilter($filter2);

        $trace = [
            'file' => '/app/src/Service.php',
            'line' => 42,
        ];

        $result = $this->filterChain->shouldSkip($trace);

        self::assertFalse($result);
    }

    public function testFilterChainSortsByPriority(): void
    {
        $filter1 = $this->createFilter(false, 50);
        $filter2 = $this->createFilter(false, 100);
        $filter3 = $this->createFilter(false, 75);

        $this->filterChain->addFilter($filter1);
        $this->filterChain->addFilter($filter2);
        $this->filterChain->addFilter($filter3);

        $filters = $this->filterChain->getFilters();

        self::assertSame(100, $filters[0]->getPriority());
        self::assertSame(75, $filters[1]->getPriority());
        self::assertSame(50, $filters[2]->getPriority());
    }

    private function createFilter(bool $shouldSkip, int $priority): FilterInterface
    {
        return new class($shouldSkip, $priority) implements FilterInterface {
            public function __construct(
                private bool $shouldSkip,
                private int $priority
            ) {
            }

            /**
             * @param array<string, mixed> $trace
             */
            public function shouldSkip(array $trace): bool
            {
                return $this->shouldSkip;
            }

            public function getPriority(): int
            {
                return $this->priority;
            }
        };
    }
}
