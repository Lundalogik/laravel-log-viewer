<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Routing\Concerns;

trait RegistersRouteClasses
{
    protected static function mapRouteClasses(iterable $routes): void
    {
        foreach ($routes as $route) {
            if (method_exists($route, 'map')) {
                app()->call("{$route}@map");
            }
        }
    }

    protected static function bindRouteClasses(iterable $routes): void
    {
        foreach ($routes as $route) {
            if (method_exists($route, 'bindings')) {
                app()->call("{$route}@bindings");
            }
        }
    }
}
