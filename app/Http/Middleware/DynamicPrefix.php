<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class DynamicPrefix
{
    public function handle($request, Closure $next)
    {
        // Check if the user is authenticated
        if (Auth::check()) {
            // Determine the prefix based on the user's role
            $prefix = Auth::user()->role->key;

            // Store the prefix in the session or request
            $request->route()->setPrefix($prefix);
        }

        return $next($request);
    }
}
