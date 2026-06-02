<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        if (! auth()->user()->hasAnyRole(['super-admin', 'admin', 'editor'])) {
            abort(403, 'Access denied. Insufficient permissions.');
        }

        return $next($request);
    }
}
