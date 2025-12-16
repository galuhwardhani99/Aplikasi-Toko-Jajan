<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (auth()->check()) {
            logger('RoleMiddleware aktif. User login: ' . auth()->user()->email .
                   ' | usertype: ' . auth()->user()->usertype .
                   ' | role diminta: ' . $role);
        }

        if (auth()->check() && auth()->user()->usertype === $role) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
