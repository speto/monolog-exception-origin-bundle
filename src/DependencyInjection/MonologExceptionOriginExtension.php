<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\DependencyInjection;

use MonologExceptionOrigin\Filter\FilterChain;
use MonologExceptionOrigin\Filter\Strategy\VendorFilter;
use MonologExceptionOrigin\Processor\ExceptionOriginProcessor;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\DependencyInjection\Extension\Extension;
use Symfony\Component\DependencyInjection\Reference;

class MonologExceptionOriginExtension extends Extension
{
    /**
     * @param array<string, mixed> $configs
     */
    public function load(array $configs, ContainerBuilder $container): void
    {
        // Register default filters
        $container->register('vendor_filter', VendorFilter::class);

        // Register FilterChain service with default filters
        $filterChain = $container->register(FilterChain::class, FilterChain::class)
            ->addMethodCall('addFilter', [new Reference('vendor_filter')]);

        // Register ExceptionOriginProcessor service with default config
        $container->register(ExceptionOriginProcessor::class, ExceptionOriginProcessor::class)
            ->setArgument(0, new Reference(FilterChain::class))
            ->setArgument(1, [])
            ->addTag('monolog.processor');
    }
}
