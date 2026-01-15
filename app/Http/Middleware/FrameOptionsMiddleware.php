<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class FrameOptionsMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Set X-Frame-Options header to DENY or SAMEORIGIN
        header('X-Frame-Options: SAMEORIGIN'); // or 'DENY'

        // Set Content-Security-Policy header to prevent framing
        header("Content-Security-Policy: frame-ancestors 'self'");

        // Proceed with the request
        return $next($request);
    }
}
