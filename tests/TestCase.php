<?php

namespace Yamous\MailSandbox\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Yamous\MailSandbox\MailSandboxServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app)
    {
        return [
            MailSandboxServiceProvider::class,
        ];
    }

    protected function defineDatabaseMigrations()
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
    }
}
