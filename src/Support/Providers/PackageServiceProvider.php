<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Providers;

use Arcanedev\LogViewer\Support\Providers\Concerns\{HasConfig, HasTranslations, HasViews};
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\Str;
use ReflectionClass;

abstract class PackageServiceProvider extends ServiceProvider
{
    use HasConfig,
        HasTranslations,
        HasViews;

    protected $vendor = 'arcanedev';

    protected $package;

    protected $basePath;

    public function __construct(Application $app)
    {
        parent::__construct($app);

        $this->basePath = $this->resolveBasePath();
    }

    protected function resolveBasePath()
    {
        return dirname(
            (new ReflectionClass($this))->getFileName(),
            2
        );
    }

    public function getBasePath()
    {
        return $this->basePath;
    }

    protected function getVendorName()
    {
        return $this->vendor;
    }

    protected function getPackageName()
    {
        return $this->package;
    }

    public function register(): void
    {
        parent::register();

        $this->checkPackageName();
    }

    protected function publishAll(): void
    {
        $this->publishConfig();
        $this->publishTranslations();
        $this->publishViews();
    }

    protected function checkPackageName(): void
    {
        if (empty($this->getVendorName()) || empty($this->getPackageName())) {
            throw new \RuntimeException('Package name is not specified.');
        }
    }

    protected function getPublishedTags(string $tag): array
    {
        $package = $this->getPackageName();

        return array_map(function ($name) {
            return Str::slug($name);
        }, [$this->getVendorName(), $package, $tag, $package . '-' . $tag]);
    }
}
