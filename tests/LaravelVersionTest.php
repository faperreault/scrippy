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
