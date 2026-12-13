<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** Autorización por rol. Uso: RoleMiddleware::class.':admin,organization' */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        abort_unless($request->user() && $request->user()->hasRole(...$roles), 403, 'No tienes permiso para esta sección.');

        return $next($request);
    }
}
