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
