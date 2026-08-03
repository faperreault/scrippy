# Laravel 13 Upgrade Design

## Goal

Prepare Scrippy for a new major release that supports Laravel 13 exclusively.

## Scope

- Raise the package's minimum PHP version from 8.2 to 8.3.
- Replace the Laravel 10–12 framework constraint with Laravel 13.
- Resolve the latest compatible releases allowed by the existing runtime dependency constraints.
- Add a minimal Laravel 13 package test harness that proves the service provider boots and registers the package's command, configuration, and migrations.
- Update installation documentation only where the new PHP and Laravel requirements need to be explicit.

## Approach

The upgrade will preserve all existing runtime behavior. The production code does not use any APIs identified by the Laravel 13 upgrade guide as breaking, so production changes will be made only if dependency resolution or the smoke tests expose a concrete incompatibility.

The package will use Orchestra Testbench 11 and a PHPUnit version compatible with Laravel 13 and PHP 8.3. Because this is a reusable library, `composer.lock` will not be committed; clean Composer resolution is part of verification.

## Verification

- Strict Composer manifest validation succeeds.
- Composer resolves and installs the Laravel 13 dependency graph from a clean state.
- The package test suite passes under the installed Laravel 13 framework.
- PHP syntax checks pass for package source, configuration, migrations, and tests.

## Non-goals

- Refactoring existing package behavior.
- Adding new Scrippy features.
- Supporting Laravel 12 or earlier in this major release.
- Expanding the test suite beyond the Laravel 13 compatibility surface needed for this upgrade.
