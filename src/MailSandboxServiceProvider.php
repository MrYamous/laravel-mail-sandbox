<?php

namespace Yamous\RouteDebugger;

use Illuminate\Support\ServiceProvider;

class RouteDebuggerServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__ . '../database/migrations/');
    }
}
