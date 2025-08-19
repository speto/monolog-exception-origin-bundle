<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Tests\Functional;

use Monolog\Level;
use Monolog\LogRecord;
use MonologExceptionOrigin\Filter\FilterChain;
use MonologExceptionOrigin\Processor\ExceptionOriginProcessor;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;

class BundleIntegrationTest extends KernelTestCase
{
    protected function setUp(): void
    {
        self::bootKernel([
            'config_dir' => __DIR__ . '/../Fixtures/config',
        ]);
    }

    public function testBundleLoadsWithDefaultConfiguration(): void
    {
        $container = self::getContainer();

        self::assertTrue($container->has(FilterChain::class));
        self::assertTrue($container->has(ExceptionOriginProcessor::class));
    }

    public function testProcessorIsRegistered(): void
    {
        $container = self::getContainer();

        $processor = $container->get(ExceptionOriginProcessor::class);

        self::assertInstanceOf(ExceptionOriginProcessor::class, $processor);
    }

    public function testFilterChainIsRegistered(): void
    {
        $container = self::getContainer();

        $filterChain = $container->get(FilterChain::class);

        self::assertInstanceOf(FilterChain::class, $filterChain);
        self::assertNotEmpty($filterChain->getFilters());
    }

    public function testProcessorActuallyProcessesExceptions(): void
    {
        $container = self::getContainer();
        $processor = $container->get(ExceptionOriginProcessor::class);
        self::assertInstanceOf(ExceptionOriginProcessor::class, $processor);

        // Create a test exception with a stack trace
        try {
            $this->throwTestException();
        } catch (\Exception $exception) {
            // Create a log record with the exception
            $logRecord = new LogRecord(
                datetime: new \DateTimeImmutable(),
                channel: 'test',
                level: Level::Error,
                message: 'Test exception',
                context: [
                    'exception' => $exception,
                ]
            );

            // Process the record
            $processedRecord = $processor($logRecord);

            // Verify the processor added exception origin data
            self::assertArrayHasKey('exception_origin', $processedRecord->extra);
            self::assertIsArray($processedRecord->extra['exception_origin']);

            // Verify the origin contains expected fields
            $origin = $processedRecord->extra['exception_origin'];
            self::assertArrayHasKey('file', $origin);
            self::assertArrayHasKey('line', $origin);
            self::assertStringContainsString('BundleIntegrationTest.php', $origin['file']);
        }
    }

    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    private function throwTestException(): void
    {
        throw new \RuntimeException('Test exception for functional test');
    }
}
