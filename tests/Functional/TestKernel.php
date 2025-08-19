<?php

declare(strict_types=1);

namespace MonologExceptionOrigin\Tests\Functional;

use MonologExceptionOrigin\MonologExceptionOriginBundle;
use Symfony\Bundle\FrameworkBundle\FrameworkBundle;
use Symfony\Bundle\MonologBundle\MonologBundle;
use Symfony\Component\Config\Loader\LoaderInterface;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;

class TestKernel extends Kernel
{
    private string $configDir;

    public function __construct(string $environment, bool $debug, ?string $configDir = null)
    {
        $this->configDir = $configDir ?? __DIR__ . '/../Fixtures/config';
        parent::__construct($environment, $debug);
    }

    /**
     * @return iterable<\Symfony\Component\HttpKernel\Bundle\BundleInterface>
     */
    public function registerBundles(): iterable
    {
        return [new FrameworkBundle(), new MonologBundle(), new MonologExceptionOriginBundle()];
    }

    public function registerContainerConfiguration(LoaderInterface $loader): void
    {
        $loader->load($this->configDir . '/framework.yaml');
        $loader->load($this->configDir . '/monolog.yaml');
        $loader->load($this->configDir . '/monolog_exception_origin.yaml');
    }

    public function getProjectDir(): string
    {
        return __DIR__ . '/../../';
    }

    public function getCacheDir(): string
    {
        return __DIR__ . '/../../var/cache/' . $this->environment;
    }

    public function getLogDir(): string
    {
        return __DIR__ . '/../../var/log';
    }

    public function loadRoutes(RoutingConfigurator $routes): void
    {
        // No routes needed for this test kernel
    }
}
