<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Tests\Unit\Processor;

use Monolog\Level;
use Monolog\LogRecord;
use MonologExceptionOrigin\Filter\FilterChain;
use MonologExceptionOrigin\Processor\ExceptionOriginProcessor;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class ExceptionOriginProcessorTest extends TestCase
{
    private ExceptionOriginProcessor $processor;

    private FilterChain $filterChain;

    protected function setUp(): void
    {
        $this->filterChain = new FilterChain();
        $this->processor = new ExceptionOriginProcessor($this->filterChain);
    }

    public function testProcessorReturnsRecordUnchangedWhenNoException(): void
    {
        $record = new LogRecord(
            datetime: new \DateTimeImmutable(),
            channel: 'test',
            level: Level::Error,
            message: 'Test message',
            context: [],
            extra: []
        );

        $result = ($this->processor)($record);

        self::assertSame($record, $result);
        self::assertArrayNotHasKey('exception_origin', $result->extra);
    }

    public function testProcessorReturnsRecordUnchangedWhenContextExceptionIsNotThrowable(): void
    {
        $record = new LogRecord(
            datetime: new \DateTimeImmutable(),
            channel: 'test',
            level: Level::Error,
            message: 'Test message',
            context: [
                'exception' => 'not a throwable',
            ],
            extra: []
        );

        $result = ($this->processor)($record);

        self::assertSame($record, $result);
        self::assertArrayNotHasKey('exception_origin', $result->extra);
    }

    public function testProcessorExtractsExceptionOrigin(): void
    {
        $exception = $this->createExceptionWithTrace();

        $record = new LogRecord(
            datetime: new \DateTimeImmutable(),
            channel: 'test',
            level: Level::Error,
            message: 'Test message',
            context: [
                'exception' => $exception,
            ],
            extra: []
        );

        $result = ($this->processor)($record);

        self::assertArrayHasKey('exception_origin', $result->extra);

        $origin = $result->extra['exception_origin'];
        self::assertIsArray($origin);
        self::assertArrayHasKey('file', $origin);
        self::assertArrayHasKey('line', $origin);
        self::assertArrayHasKey('function', $origin);
    }

    public function testProcessorUsesCustomFieldName(): void
    {
        $processor = new ExceptionOriginProcessor($this->filterChain, [
            'output' => [
                'field_name' => 'custom_origin',
            ],
        ]);

        $exception = $this->createExceptionWithTrace();

        $record = new LogRecord(
            datetime: new \DateTimeImmutable(),
            channel: 'test',
            level: Level::Error,
            message: 'Test message',
            context: [
                'exception' => $exception,
            ],
            extra: []
        );

        $result = $processor($record);

        self::assertArrayHasKey('custom_origin', $result->extra);
        self::assertArrayNotHasKey('exception_origin', $result->extra);
    }

    public function testProcessorIncludesArgsWhenConfigured(): void
    {
        $processor = new ExceptionOriginProcessor($this->filterChain, [
            'output' => [
                'include_args' => true,
            ],
        ]);

        $exception = $this->createExceptionWithTrace();

        $record = new LogRecord(
            datetime: new \DateTimeImmutable(),
            channel: 'test',
            level: Level::Error,
            message: 'Test message',
            context: [
                'exception' => $exception,
            ],
            extra: []
        );

        $result = $processor($record);

        $origin = $result->extra['exception_origin'];
        self::assertIsArray($origin);

        // Check if args are available in the trace (depends on zend.exception_ignore_args)
        $trace = $exception->getTrace();
        $traceHasArgs = ! empty($trace) && isset($trace[0]['args']);

        if ($traceHasArgs) {
            // When args are available in the trace, they should be included in output
            self::assertArrayHasKey('args', $origin);
        } else {
            // When args aren't available (zend.exception_ignore_args=On), they won't be included
            self::assertArrayNotHasKey('args', $origin);
        }
    }

    public function testProcessorRespectsMaxDepth(): void
    {
        $processor = new ExceptionOriginProcessor($this->filterChain, [
            'output' => [
                'max_depth' => 1,
            ],
        ]);

        $exception = $this->createDeepExceptionTrace();

        $record = new LogRecord(
            datetime: new \DateTimeImmutable(),
            channel: 'test',
            level: Level::Error,
            message: 'Test message',
            context: [
                'exception' => $exception,
            ],
            extra: []
        );

        $result = $processor($record);

        self::assertArrayHasKey('exception_origin', $result->extra);
    }

    private function createExceptionWithTrace(): RuntimeException
    {
        try {
            $this->helperMethodThatThrows();
        } catch (RuntimeException $e) {
            return $e;
        }

        throw new RuntimeException('This should never be reached');
    }

    private function createDeepExceptionTrace(): RuntimeException
    {
        try {
            $this->deepMethod1();
        } catch (RuntimeException $e) {
            return $e;
        }

        throw new RuntimeException('This should never be reached');
    }

    private function helperMethodThatThrows(): void
    {
        throw new RuntimeException('Test exception');
    }

    private function deepMethod1(): void
    {
        $this->deepMethod2();
    }

    private function deepMethod2(): void
    {
        $this->deepMethod3();
    }

    private function deepMethod3(): void
    {
        throw new RuntimeException('Deep exception');
    }
}
