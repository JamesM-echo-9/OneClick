# OneClick Plugin - Automated Tests

## Overview

This directory contains automated PHPUnit tests for the OneClick GLPI plugin. Tests are organized to cover all major functionality including template management, default statuses, and redirect behavior.

## Setup

### 1. Install Dependencies

```bash
cd /var/www/html/glpi/plugins/oneclick
composer install
```

### 2. Prerequisites

- GLPI must be installed and configured
- OneClick plugin must be installed and activated
- PHPUnit 9.5+ or 10.x or 11.x
- PHP 8.1+

## Running Tests

### Run All Tests

```bash
cd /var/www/html/glpi/plugins/oneclick
vendor/bin/phpunit
```

Or use composer:

```bash
composer test
```

### Run Specific Test Suite

```bash
# Run only default status tests
vendor/bin/phpunit tests/DefaultStatusTest.php

# Run only redirect behavior tests
vendor/bin/phpunit tests/RedirectBehaviorTest.php

# Run only template tests
vendor/bin/phpunit tests/TemplateTest.php
```

### Run with Coverage

```bash
composer test-coverage
```

This will generate an HTML coverage report in `tests/coverage/`.

## Test Structure

```
tests/
├── bootstrap.php               # Test initialization
├── OneclickTestCase.php       # Base test case with helpers
├── DefaultStatusTest.php       # Tests for v1.1.1 default status changes
├── RedirectBehaviorTest.php    # Tests for CLOSED ticket redirect behavior
└── TemplateTest.php           # Tests for template CRUD operations
```

## Test Coverage

### DefaultStatusTest.php

Tests for v1.1.1 default status changes:

- ✅ Tickets default to CLOSED status
- ✅ Tickets respect custom status when set in template
- ✅ Changes default to ACCEPTED status  
- ✅ Changes respect custom status when set in template

### RedirectBehaviorTest.php

Tests for v1.1.1 redirect behavior:

- ✅ CLOSED tickets redirect to dashboard
- ✅ Non-CLOSED tickets redirect to ticket view
- ✅ All ticket statuses behave correctly (data provider test)

### TemplateTest.php

Tests for template functionality:

- ✅ Create ticket template
- ✅ Create change template
- ✅ Assign groups to ticket template
- ✅ Assign groups to change template
- ✅ Template active/inactive status
- ✅ Template with all fields populated

## Writing New Tests

1. Extend `OneclickTestCase` for access to helper methods
2. Use `setUp()` and `tearDown()` for test initialization/cleanup
3. Always clean up created test data
4. Use descriptive test method names starting with `test`
5. Add PHPDoc comments explaining what the test validates

### Example

```php
<?php

namespace GlpiPlugin\Oneclick\Tests;

class MyFeatureTest extends OneclickTestCase
{
    public function testMyFeature(): void
    {
        // Arrange
        $categoryId = $this->createTestCategory();
        
        // Act
        // ... perform the action
        
        // Assert
        $this->assertEquals($expected, $actual);
        
        // Cleanup
        $this->cleanupTestCategory($categoryId);
    }
}
```

## Helper Methods

The `OneclickTestCase` base class provides:

- `createTestEntity()` - Create test entity
- `createTestGroup()` - Create test group
- `createTestCategory()` - Create test ITIL category
- `cleanupTestEntity($id)` - Delete test entity
- `cleanupTestGroup($id)` - Delete test group
- `cleanupTestCategory($id)` - Delete test category

## Continuous Integration

These tests can be integrated into CI/CD pipelines:

```yaml
# Example .github/workflows/tests.yml
name: Tests
on: [push, pull_request]
jobs:
  test:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v2
      - name: Install GLPI
        run: # ... install GLPI
      - name: Install Plugin
        run: # ... install OneClick
      - name: Run Tests
        run: |
          cd plugins/oneclick
          composer install
          vendor/bin/phpunit
```

## Troubleshooting

### "Plugin must be installed before running tests"

Ensure OneClick is installed in GLPI:
```bash
cd /var/www/html/glpi/plugins/oneclick
php -r "require '../../../inc/includes.php'; \$p = new Plugin(); \$p->install('oneclick');"
```

### Database errors

Tests require a working GLPI database connection. Check `/var/www/html/glpi/config/config_db.php`.

### Permission errors

Ensure test files have proper permissions:
```bash
chown -R www-data:www-data /var/www/html/glpi/plugins/oneclick
```

## Version History

### v1.1.1 (2026-01-26)
- Initial test suite created
- Tests for default status changes (CLOSED tickets, ACCEPTED changes)
- Tests for redirect behavior
- Tests for template management

## License

GPLv3 - Same as OneClick plugin
