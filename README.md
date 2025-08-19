# Monolog Exception Origin Bundle

[![CI](https://github.com/speto/monolog-exception-origin-bundle/workflows/CI/badge.svg)](https://github.com/speto/monolog-exception-origin-bundle/actions)
[![PHPStan Level 9](https://img.shields.io/badge/PHPStan-level%209-brightgreen.svg)](https://phpstan.org/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

A Symfony bundle that extracts the actual origin location from exceptions in Monolog logs, showing where errors truly occurred rather than where they were logged.

## Problem

Monolog shows where the exception was logged, not where it occurred:

```json
{
    "message": "Type property not found for abstract object",
    "context": {
        "exception": "[object] (Exception: ...)"
    },
    "extra": {
        "file": "/vendor/symfony/http-kernel/EventListener/ErrorListener.php",
        "line": 171,
        "class": "Symfony\\Component\\HttpKernel\\EventListener\\ErrorListener",
        "function": "logException"
    }
}
```

## Solution

With this bundle, you see the real origin:

```json
{
    "message": "Type property not found for abstract object",
    "context": {
        "exception": "[object] (Exception: ...)"
    },
    "extra": {
        "exception_origin": {
            "file": "/app/src/Service/UserService.php",
            "line": 43,
            "class": "App\\Service\\UserService",
            "function": "getData",
            "type": "->"
        },
        "file": "/vendor/symfony/http-kernel/EventListener/ErrorListener.php",
        "line": 171,
        "class": "Symfony\\Component\\HttpKernel\\EventListener\\ErrorListener",
        "function": "logException"
    }
}
```

## Installation

```bash
composer require speto/monolog-exception-origin-bundle
```

If using Symfony Flex, the bundle will be automatically registered. Otherwise, add it to `config/bundles.php`:

```php
return [
    // ...
    MonologExceptionOrigin\MonologExceptionOriginBundle::class => ['all' => true],
];
```

## Usage

### Basic Configuration

The bundle works out of the box with sensible defaults. For custom configuration, create `config/packages/monolog_exception_origin.yaml`:

```yaml
monolog_exception_origin:
    enabled: true
    filters:
        vendor:
            enabled: true
            paths:
                - '/vendor/'
                - '/var/cache/'
        namespace:
            enabled: true
            namespaces:
                - 'Symfony\'
                - 'Doctrine\'
                - 'Monolog\'
        path:
            enabled: true
            patterns:
                - '*/Bridge/*'
                - '*/Component/*'
        class:
            enabled: false
            classes: []
    output:
        field_name: 'exception_origin'
        include_args: false
        max_depth: 10
    advanced:
        skip_internal_functions: true
        prefer_app_namespace: 'App\'
```

### Standalone Library Usage

```php
use MonologExceptionOrigin\Processor\ExceptionOriginProcessor;
use MonologExceptionOrigin\Filter\FilterChain;
use MonologExceptionOrigin\Filter\Strategy\VendorFilter;
use MonologExceptionOrigin\Filter\Strategy\NamespaceFilter;

$filterChain = new FilterChain();
$filterChain->addFilter(new VendorFilter());
$filterChain->addFilter(new NamespaceFilter(['Symfony\\', 'Doctrine\\']));

$processor = new ExceptionOriginProcessor($filterChain);
$logger->pushProcessor($processor);
```

### Custom Filter Strategy

Create custom filters by implementing `FilterInterface`:

```php
namespace App\Logging\Filter;

use MonologExceptionOrigin\Filter\FilterInterface;

class DomainFilter implements FilterInterface
{
    public function shouldSkip(array $trace): bool
    {
        // Skip infrastructure layer
        if (str_contains($trace['class'] ?? '', 'Infrastructure\\')) {
            return true;
        }
        
        return false;
    }
    
    public function getPriority(): int
    {
        return 50; // Higher priority runs first
    }
}
```

Register in services:

```yaml
services:
    App\Logging\Filter\DomainFilter:
        tags:
            - { name: 'monolog_exception_origin.filter', priority: 50 }
```


## Features

- **🎯 Precise Error Location**: Immediately see where errors actually occurred
- **⚙️ Flexible Filtering**: Configure what to skip based on your needs
- **🔧 Strategy Pattern**: Easy to extend with custom filters
- **📦 Dual Usage**: Works as Symfony bundle or standalone library
- **⚡ Performance**: Minimal overhead, only processes when exception present
- **📊 Clean Output**: Structured data instead of string traces
- **🔍 App Namespace Preference**: Prioritizes your application code

## Filter Types

### Vendor Filter
Skips files in vendor directories:
```yaml
filters:
    vendor:
        enabled: true
        paths: ['/vendor/', '/var/cache/']
```

### Namespace Filter
Skips specific namespaces:
```yaml
filters:
    namespace:
        enabled: true
        namespaces: ['Symfony\', 'Doctrine\', 'Monolog\']
```

### Path Filter
Skips path patterns using fnmatch:
```yaml
filters:
    path:
        enabled: true
        patterns: ['*/Bridge/*', '*/Component/*']
```

### Class Filter
Skips specific class names:
```yaml
filters:
    class:
        enabled: true
        classes: ['ErrorHandler', 'ExceptionListener']
```

## Development

### Running Tests

```bash
# Install dependencies
composer install

# Run all tests
vendor/bin/phpunit

# Run with coverage
vendor/bin/phpunit --coverage-html var/coverage

# Run specific test suites
vendor/bin/phpunit tests/Unit
vendor/bin/phpunit tests/Functional
```

### Code Quality

```bash
# Check coding standards
vendor/bin/ecs check

# Fix coding standards
vendor/bin/ecs check --fix

# Run static analysis
vendor/bin/phpstan analyse
```

## Requirements

- PHP 8.1+
- Symfony 6.0+ or 7.0+
- Monolog 3.0+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Add tests for new functionality
4. Ensure all tests pass: `vendor/bin/phpunit`
5. Check code quality: `vendor/bin/ecs check && vendor/bin/phpstan analyse`
6. Submit a pull request

## License

MIT License - see [LICENSE](LICENSE) file for details.

## Author

**Stefan Petovsky**
- GitHub: [@speto](https://github.com/speto)
- Email: stefan.petovsky@gmail.com