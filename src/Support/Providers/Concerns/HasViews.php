<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Providers\Concerns;

trait HasViews
{
    protected function getViewsPath(): string
    {
        return $this->getBasePath() . DIRECTORY_SEPARATOR . 'views';
    }

    protected function getViewsDestinationPath(): string
    {
        return $this->app['config']['view.paths'][0] . DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR . $this->getPackageName();
    }

    protected function publishViews(?string $path = null): void
    {
        $this->publishes([
            $this->getViewsPath() => $path ?: $this->getViewsDestinationPath(),
        ], $this->getPublishedTags('views'));
    }

    protected function loadViews(): void
    {
        $this->loadViewsFrom($this->getViewsPath(), $this->getPackageName());
    }
}
