<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Tests\Unit\Filter\Strategy;

use MonologExceptionOrigin\Filter\Strategy\NamespaceFilter;
use PHPUnit\Framework\TestCase;

class NamespaceFilterTest extends TestCase
{
    public function testFilterReturnsCorrectPriority(): void
    {
        $filter = new NamespaceFilter();

        self::assertSame(60, $filter->getPriority());
    }

    public function testFilterSkipsMatchingNamespace(): void
    {
        $filter = new NamespaceFilter(['App\\Service\\']);

        $trace = [
            'class' => 'App\\Service\\UserService',
        ];

        self::assertTrue($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipNonMatchingNamespace(): void
    {
        $filter = new NamespaceFilter(['App\\Service\\']);

        $trace = [
            'class' => 'App\\Controller\\UserController',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipWhenNoClassInTrace(): void
    {
        $filter = new NamespaceFilter(['App\\Service\\']);

        $trace = [
            'file' => '/path/to/file.php',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotSkipWhenClassIsNotString(): void
    {
        $filter = new NamespaceFilter(['App\\Service\\']);

        $trace = [
            'class' => 123,
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterWithEmptyNamespacesDoesNotSkip(): void
    {
        $filter = new NamespaceFilter([]);

        $trace = [
            'class' => 'App\\Service\\UserService',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }

    public function testFilterMatchesNamespacePrefix(): void
    {
        $filter = new NamespaceFilter(['App\\']);

        $trace = [
            'class' => 'App\\Service\\UserService',
        ];

        self::assertTrue($filter->shouldSkip($trace));
    }

    public function testFilterDoesNotMatchPartialNamespace(): void
    {
        $filter = new NamespaceFilter(['App\\Service\\']);

        $trace = [
            'class' => 'App\\ServiceProvider',
        ];

        self::assertFalse($filter->shouldSkip($trace));
    }
}
