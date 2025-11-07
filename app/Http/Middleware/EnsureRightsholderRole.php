<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRightsholderRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->hasRole('Rightsholder')) {
            abort(403, 'Access denied. Rightsholder role required.');
        }

        return $next($request);
    }
}

