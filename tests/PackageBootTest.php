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
