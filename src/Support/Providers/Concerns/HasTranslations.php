<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Providers\Concerns;

trait HasTranslations
{
    protected function getTranslationsFolderName(): string
    {
        return 'translations';
    }

    protected function getTranslationsPath(): string
    {
        return $this->getBasePath() . DIRECTORY_SEPARATOR . $this->getTranslationsFolderName();
    }

    protected function getTranslationsDestinationPath(): string
    {
        return $this->app->langPath(
            'vendor' . DIRECTORY_SEPARATOR . $this->getPackageName()
        );
    }

    protected function publishTranslations(?string $path = null): void
    {
        $this->publishes([
            $this->getTranslationsPath() => $path ?: $this->getTranslationsDestinationPath(),
        ], $this->getPublishedTags('translations'));
    }

    protected function loadTranslations(): void
    {
        $packagePath = $this->getTranslationsPath();
        $vendorPath = $this->getTranslationsDestinationPath();

        $this->loadTranslationsFrom($packagePath, $this->getPackageName());
        $this->loadJsonTranslationsFrom(file_exists($vendorPath) ? $vendorPath : $packagePath);
    }
}
