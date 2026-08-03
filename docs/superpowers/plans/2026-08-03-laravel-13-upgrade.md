# Laravel 13 Upgrade Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Release Scrippy as a Laravel 13-only package with a verified PHP 8.3+ compatibility baseline.

**Architecture:** Keep the package's runtime behavior unchanged and express the new platform boundary through Composer. Add a small PHPUnit/Testbench suite that first detects the old Laravel major, then verifies that the package service provider boots and registers its Laravel integration points after the dependency upgrade.

**Tech Stack:** PHP 8.3+, Laravel 13, Composer 2, Orchestra Testbench 11, PHPUnit 12

---

### Task 1: Add a Failing Laravel Major-Version Guard

**Files:**
- Modify: `composer.json`
- Create: `phpunit.xml`
- Create: `tests/LaravelVersionTest.php`

- [ ] **Step 1: Add the PHPUnit development harness**

Add these top-level sections to `composer.json` while leaving the existing runtime requirements unchanged:

```json
"require-dev": {
    "phpunit/phpunit": "^12.0"
},
"autoload-dev": {
    "psr-4": {
        "Scrippy\\Tests\\": "tests"
    }
},
"scripts": {
    "test": "phpunit"
}
```

- [ ] **Step 2: Configure PHPUnit**

Create `phpunit.xml`:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<phpunit xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
         xsi:noNamespaceSchemaLocation="https://schema.phpunit.de/12.0/phpunit.xsd"
         bootstrap="vendor/autoload.php"
         colors="true"
         cacheDirectory=".phpunit.cache">
    <testsuites>
        <testsuite name="Scrippy">
            <directory>tests</directory>
        </testsuite>
    </testsuites>
</phpunit>
```

- [ ] **Step 3: Write the Laravel 13 guard test**

Create `tests/LaravelVersionTest.php`:

```php
<?php

namespace Scrippy\Tests;

use Illuminate\Foundation\Application;
use PHPUnit\Framework\TestCase;

class LaravelVersionTest extends TestCase
{
    public function test_package_targets_laravel_13(): void
    {
        $this->assertStringStartsWith('13.', Application::VERSION);
    }
}
```

- [ ] **Step 4: Install the test dependency and verify the guard fails**

Run: `composer update --no-interaction --prefer-dist`

Expected: dependency resolution succeeds with Laravel 12 because the runtime constraint has not changed yet.

Run: `composer test`

Expected: FAIL because `Illuminate\Foundation\Application::VERSION` starts with `12.`, proving the test detects the pre-upgrade framework.

- [ ] **Step 5: Commit the failing compatibility guard**

```bash
git add composer.json phpunit.xml tests/LaravelVersionTest.php
git commit -m "test: guard Laravel 13 compatibility"
```

### Task 2: Upgrade the Platform Dependencies

**Files:**
- Modify: `composer.json`

- [ ] **Step 1: Set the Laravel 13-only constraints**

Change the relevant Composer sections to:

```json
"require": {
    "php": "^8.3",
    "laravel/framework": "^13.0",
    "lorisleiva/laravel-actions": "^2.4",
    "graham-campbell/github": "^13.0"
},
"require-dev": {
    "orchestra/testbench": "^11.0",
    "phpunit/phpunit": "^12.0"
}
```

- [ ] **Step 2: Resolve the Laravel 13 dependency graph**

Run: `composer update --with-all-dependencies --no-interaction --prefer-dist`

Expected: Composer installs Laravel 13, Orchestra Testbench 11, PHPUnit 12, and compatible runtime dependency releases.

- [ ] **Step 3: Verify the version guard passes**

Run: `composer test`

Expected: PASS with one test and zero failures.

- [ ] **Step 4: Commit the dependency upgrade**

```bash
git add composer.json
git commit -m "build: require Laravel 13"
```

### Task 3: Verify the Package Boots Under Laravel 13

**Files:**
- Create: `tests/TestCase.php`
- Create: `tests/PackageBootTest.php`

- [ ] **Step 1: Add the package Testbench base class**

Create `tests/TestCase.php`:

```php
<?php

namespace Scrippy\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Scrippy\ScrippyServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            ScrippyServiceProvider::class,
        ];
    }
}
```

- [ ] **Step 2: Add package integration smoke tests**

Create `tests/PackageBootTest.php`:

```php
<?php

namespace Scrippy\Tests;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\ServiceProvider;
use Scrippy\ScrippyServiceProvider;

class PackageBootTest extends TestCase
{
    public function test_service_provider_registers_the_make_command(): void
    {
        $this->assertArrayHasKey('make:scrippy', Artisan::all());
    }

    public function test_service_provider_registers_publishable_configuration(): void
    {
        $scrippyPaths = ServiceProvider::pathsToPublish(
            ScrippyServiceProvider::class,
            'scrippy-config',
        );
        $githubPaths = ServiceProvider::pathsToPublish(
            ScrippyServiceProvider::class,
            'github-config',
        );

        $this->assertContains(config_path('scrippy.php'), $scrippyPaths);
        $this->assertContains(config_path('github.php'), $githubPaths);
    }

    public function test_service_provider_registers_the_migration_path(): void
    {
        $migrationPaths = array_map(
            static fn (string $path): string => realpath($path),
            $this->app->make('migrator')->paths(),
        );

        $this->assertContains(realpath(__DIR__.'/../database/migrations'), $migrationPaths);
    }
}
```

- [ ] **Step 3: Run the complete suite**

Run: `composer test`

Expected: PASS with four tests and zero failures.

- [ ] **Step 4: Commit the Laravel integration tests**

```bash
git add tests/TestCase.php tests/PackageBootTest.php
git commit -m "test: verify package boots on Laravel 13"
```

### Task 4: Document and Verify the Release Baseline

**Files:**
- Modify: `README.md`

- [ ] **Step 1: Document the platform requirements**

Add this sentence immediately below the Installation heading:

```markdown
This major version requires PHP 8.3 or later and Laravel 13.
```

- [ ] **Step 2: Run all release checks**

Run: `composer validate --strict`

Expected: the manifest is valid, with no errors.

Run: `composer update --with-all-dependencies --no-interaction --prefer-dist`

Expected: clean resolution succeeds and installs Laravel 13; the ignored `composer.lock` is not staged.

Run: `composer test`

Expected: all four tests pass with zero failures.

Run: `find src config database/migrations tests -type f -name '*.php' -print0 | xargs -0 -n1 php -l`

Expected: every PHP file reports no syntax errors.

Run: `git diff --check`

Expected: no whitespace errors.

- [ ] **Step 3: Commit the release documentation**

```bash
git add README.md docs/superpowers/plans/2026-08-03-laravel-13-upgrade.md
git commit -m "docs: document Laravel 13 requirements"
```
