<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! auth()->user()?->isAdmin()) {
            abort(403, 'Access denied.');
        }

        return $next($request);
    }
}
