<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Providers\Concerns;

trait InteractsWithApplication
{
    protected function registerProviders(array $providers): void
    {
        foreach ($providers as $provider) {
            $this->registerProvider($provider);
        }
    }

    protected function registerProvider($provider, bool $force = false)
    {
        return $this->app->register($provider, $force);
    }

    protected function registerConsoleServiceProvider($provider, bool $force = false)
    {
        if ($this->app->runningInConsole()) {
            return $this->registerProvider($provider, $force);
        }

        return null;
    }

    protected function registerCommands(array $commands): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands($commands);
        }
    }

    protected function bind(string $abstract, $concrete = null, bool $shared = false): void
    {
        $this->app->bind($abstract, $concrete, $shared);
    }

    protected function singleton($abstract, $concrete = null): void
    {
        $this->app->singleton($abstract, $concrete);
    }
}
