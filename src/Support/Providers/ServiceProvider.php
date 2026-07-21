<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Providers;

use Arcanedev\LogViewer\Support\Providers\Concerns\InteractsWithApplication;
use Illuminate\Support\ServiceProvider as IlluminateServiceProvider;

abstract class ServiceProvider extends IlluminateServiceProvider
{
    use InteractsWithApplication;
}
