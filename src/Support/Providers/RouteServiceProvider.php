<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Providers;

use Arcanedev\LogViewer\Support\Routing\Concerns\RegistersRouteClasses;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as IlluminateServiceProvider;

abstract class RouteServiceProvider extends IlluminateServiceProvider
{
    use RegistersRouteClasses;
}
