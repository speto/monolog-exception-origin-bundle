<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Processor;

use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;
use MonologExceptionOrigin\Filter\FilterChain;
use Throwable;

class ExceptionOriginProcessor implements ProcessorInterface
{
    private FilterChain $filterChain;

    /**
     * @var array<string, mixed>
     */
    private array $config;

    /**
     * @param array<string, mixed> $config
     */
    public function __construct(FilterChain $filterChain, array $config = [])
    {
        $this->filterChain = $filterChain;
        $this->config = array_merge([
            'output' => [
                'field_name' => 'exception_origin',
                'include_args' => false,
                'max_depth' => 10,
            ],
        ], $config);
    }

    public function __invoke(LogRecord $record): LogRecord
    {
        if (! isset($record->context['exception']) || ! $record->context['exception'] instanceof Throwable) {
            return $record;
        }

        /** @var Throwable $exception */
        $exception = $record->context['exception'];
        $trace = $exception->getTrace();

        if (empty($trace)) {
            return $record;
        }

        $origin = $this->findOrigin($trace);
        if ($origin === null) {
            return $record;
        }

        $outputConfig = $this->config['output'] ?? [];
        $fieldName = is_array(
            $outputConfig
        ) && isset($outputConfig['field_name']) ? $outputConfig['field_name'] : 'exception_origin';
        $extra = $record->extra;
        $extra[$fieldName] = $origin;

        return $record->with(extra: $extra);
    }

    /**
     * @param array<int, array<string, mixed>> $trace
     * @return array<string, mixed>|null
     */
    private function findOrigin(array $trace): ?array
    {
        $outputConfig = $this->config['output'] ?? [];
        $maxDepth = is_array($outputConfig) && isset($outputConfig['max_depth']) ? $outputConfig['max_depth'] : 10;
        $includeArgs = is_array(
            $outputConfig
        ) && isset($outputConfig['include_args']) ? $outputConfig['include_args'] : false;

        foreach ($trace as $index => $frame) {
            if ($index >= $maxDepth) {
                break;
            }

            if ($this->filterChain->shouldSkip($frame)) {
                continue;
            }

            $origin = [
                'file' => $frame['file'] ?? null,
                'line' => $frame['line'] ?? null,
                'function' => $frame['function'] ?? null,
            ];

            if (isset($frame['class'])) {
                $origin['class'] = $frame['class'];
            }

            if ($includeArgs && isset($frame['args'])) {
                $origin['args'] = $frame['args'];
            }

            return $origin;
        }

        return null;
    }
}
