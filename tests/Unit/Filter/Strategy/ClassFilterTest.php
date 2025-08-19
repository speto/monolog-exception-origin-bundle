<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Tests\Unit\Filter\Strategy;

use MonologExceptionOrigin\Filter\Strategy\ClassFilter;
use PHPUnit\Framework\TestCase;

class ClassFilterTest extends TestCase
{
    public function testFilterReturnsCorrectPriority(): void
    {
        $filter = new ClassFilter();

        self::assertSame(70, $filter->getPriority());
    }

    public function testFilterSkipsMatchingClass(): void
    {
        $filter = new ClassFilter(['App\\Service']);

        $trace = [
            'class' => 'App\\Service\\UserService',
        ];

        self::assertTrue($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipNonMatchingClass(): void
    {
        $filter = new ClassFilter(['App\\Service']);

        $trace = [
            'class' => 'App\\Controller\\UserController',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipWhenNoClassInTrace(): void
    {
        $filter = new ClassFilter(['App\\Service']);

        $trace = [
            'file' => '/path/to/file.php',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipWhenClassIsNotString(): void
    {
        $filter = new ClassFilter(['App\\Service']);

        $trace = [
            'class' => 123,
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterWithEmptyClassesDoesNotSkip(): void
    {
        $filter = new ClassFilter([]);

        $trace = [
            'class' => 'App\\Service\\UserService',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterMatchesPartialClassName(): void
    {
        $filter = new ClassFilter(['Service']);

        $trace = [
            'class' => 'App\\UserService',
        ];

        self::assertTrue($filter->shouldSkip($trace));
    }
}
