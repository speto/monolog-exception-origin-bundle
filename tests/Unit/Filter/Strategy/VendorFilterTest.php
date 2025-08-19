<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Tests\Unit\Filter\Strategy;

use MonologExceptionOrigin\Filter\Strategy\VendorFilter;
use PHPUnit\Framework\TestCase;

class VendorFilterTest extends TestCase
{
    public function testFilterReturnsCorrectPriority(): void
    {
        $filter = new VendorFilter();

        self::assertSame(80, $filter->getPriority());
    }

    public function testFilterSkipsVendorPathsByDefault(): void
    {
        $filter = new VendorFilter();

        $trace1 = [
            'file' => '/app/vendor/package/src/File.php',
        ];
        $trace2 = [
            'file' => '/home/user/project/vendor/package/File.php',
        ];

        self::assertTrue($filter->shouldSkip($trace1));
        self::assertTrue($filter->shouldSkip($trace2));
    }

    public function testFilterSkipsCustomVendorPaths(): void
    {
        $filter = new VendorFilter(['/custom-vendor/', '/libs/']);

        $vendorTrace = [
            'file' => '/app/custom-vendor/package/src/File.php',
        ];
        $libsTrace = [
            'file' => '/app/libs/package/File.php',
        ];
        $appTrace = [
            'file' => '/app/src/Service/UserService.php',
        ];

        self::assertTrue($filter->shouldSkip($vendorTrace));
        self::assertTrue($filter->shouldSkip($libsTrace));
        self::assertFalse($filter->shouldSkip($appTrace));
    }

    public function testFilterDoesNotSkipNonVendorPath(): void
    {
        $filter = new VendorFilter();

        $trace = [
            'file' => '/app/src/Service/UserService.php',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipWhenNoFileInTrace(): void
    {
        $filter = new VendorFilter();

        $trace = [
            'class' => 'App\\Service\\UserService',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipWhenFileIsNotString(): void
    {
        $filter = new VendorFilter();

        $trace = [
            'file' => 123,
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterWithEmptyVendorPathsDoesNotSkip(): void
    {
        $filter = new VendorFilter([]);

        $trace = [
            'file' => '/app/vendor/package/src/File.php',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDefaultConstructorUsesStandardVendorPaths(): void
    {
        $filter = new VendorFilter();

        $vendorTrace1 = [
            'file' => '/app/vendor/package/File.php',
        ];
        $vendorTrace2 = [
            'file' => '/project/vendor/package/File.php',
        ];

        self::assertTrue($filter->shouldSkip($vendorTrace1));
        self::assertTrue($filter->shouldSkip($vendorTrace2));
    }
}
