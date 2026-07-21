<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Providers\Concerns;

use Illuminate\Support\Str;

trait HasConfig
{
    protected bool $multiConfigs = false;

    protected function getConfigFolder(): string
    {
        return realpath($this->getBasePath() . DIRECTORY_SEPARATOR . 'config');
    }

    protected function getConfigKey(bool $withVendor = false, string $separator = '.'): string
    {
        $package = Str::slug($this->getPackageName());

        return $withVendor
            ? Str::slug($this->getVendorName()) . $separator . $package
            : $package;
    }

    protected function getConfigFile(): string
    {
        return $this->getConfigFolder() . DIRECTORY_SEPARATOR . "{$this->getPackageName()}.php";
    }

    protected function configFilesPaths(): array|false
    {
        return glob($this->getConfigFolder() . DIRECTORY_SEPARATOR . '*.php');
    }

    protected function registerConfig(string $separator = '.'): void
    {
        $this->multiConfigs
            ? $this->registerMultipleConfigs($separator)
            : $this->registerSingleConfig();
    }

    protected function registerSingleConfig(): void
    {
        $this->mergeConfigFrom($this->getConfigFile(), $this->getConfigKey());
    }

    protected function registerMultipleConfigs(string $separator = '.'): void
    {
        foreach ($this->configFilesPaths() as $path) {
            $key = $this->getConfigKey(true, $separator) . $separator . basename($path, '.php');
            $this->mergeConfigFrom($path, $key);
        }
    }

    protected function publishConfig(?string $path = null): void
    {
        $this->multiConfigs
            ? $this->publishMultipleConfigs()
            : $this->publishSingleConfig($path);
    }

    protected function publishSingleConfig(?string $path = null): void
    {
        $this->publishes([
            $this->getConfigFile() => $path ?: config_path("{$this->getPackageName()}.php"),
        ], $this->getPublishedTags('config'));
    }

    protected function publishMultipleConfigs(): void
    {
        $paths = [];
        $package = $this->getConfigKey(true, DIRECTORY_SEPARATOR);

        foreach ($this->configFilesPaths() as $file) {
            $paths[$file] = config_path($package . DIRECTORY_SEPARATOR . basename($file));
        }

        $this->publishes($paths, $this->getPublishedTags('config'));
    }
}
