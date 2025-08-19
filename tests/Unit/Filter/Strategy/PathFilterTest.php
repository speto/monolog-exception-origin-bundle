<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Tests\Unit\Filter\Strategy;

use MonologExceptionOrigin\Filter\Strategy\PathFilter;
use PHPUnit\Framework\TestCase;

class PathFilterTest extends TestCase
{
    public function testFilterReturnsCorrectPriority(): void
    {
        $filter = new PathFilter();

        self::assertSame(50, $filter->getPriority());
    }

    public function testFilterSkipsMatchingPath(): void
    {
        $filter = new PathFilter(['/vendor/']);

        $trace = [
            'file' => '/app/vendor/package/src/File.php',
        ];

        self::assertTrue($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipNonMatchingPath(): void
    {
        $filter = new PathFilter(['/vendor/']);

        $trace = [
            'file' => '/app/src/Service/UserService.php',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipWhenNoFileInTrace(): void
    {
        $filter = new PathFilter(['/vendor/']);

        $trace = [
            'class' => 'App\\Service\\UserService',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipWhenFileIsNotString(): void
    {
        $filter = new PathFilter(['/vendor/']);

        $trace = [
            'file' => 123,
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterWithEmptyPathsDoesNotSkip(): void
    {
        $filter = new PathFilter([]);

        $trace = [
            'file' => '/app/vendor/package/src/File.php',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterMatchesPartialPath(): void
    {
        $filter = new PathFilter(['vendor']);

        $trace = [
            'file' => '/app/vendor/package/src/File.php',
        ];

        self::assertTrue($filter->shouldSkip($trace));
    }

    public function testFilterMatchesMultiplePaths(): void
    {
        $filter = new PathFilter(['/vendor/', '/cache/']);

        $vendorTrace = [
            'file' => '/app/vendor/package/src/File.php',
        ];
        $cacheTrace = [
            'file' => '/app/cache/compiled/template.php',
        ];
        $appTrace = [
            'file' => '/app/src/Service/UserService.php',
        ];

        self::assertTrue($filter->shouldSkip($vendorTrace));
        self::assertTrue($filter->shouldSkip($cacheTrace));
        self::assertFalse($filter->shouldSkip($appTrace));
    }
}
