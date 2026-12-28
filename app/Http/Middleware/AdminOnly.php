<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        // Stop anyone who is not a logged-in admin
        if (!auth()->check() || !auth()->user()->isAdmin()) {
            abort(403, 'Admins only.');
        }
        return $next($request);
    }
}
