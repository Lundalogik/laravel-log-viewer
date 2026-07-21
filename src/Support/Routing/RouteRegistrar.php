<?php

declare(strict_types=1);

namespace Arcanedev\LogViewer\Support\Routing;

use Arcanedev\LogViewer\Support\Routing\Concerns\RegistersRouteClasses;
use Illuminate\Contracts\Routing\Registrar;
use Illuminate\Routing\Router;
use Illuminate\Support\Traits\ForwardsCalls;

/**
 * @method \Illuminate\Routing\RouteRegistrar bind(string $key, \Closure $binder)
 * @method void map()
 * @method void bindings()
 *
 * @mixin \Illuminate\Routing\RouteRegistrar
 */
abstract class RouteRegistrar
{
    use RegistersRouteClasses,
        ForwardsCalls;

    public function __call(string $method, array $parameters): mixed
    {
        return $this->forwardCallToRouter(
            app(Router::class),
            $method,
            $parameters
        );
    }

    protected function forwardCallToRouter(Registrar $router, string $method, array $parameters): mixed
    {
        return $this->forwardCallTo($router, $method, $parameters);
    }
}
