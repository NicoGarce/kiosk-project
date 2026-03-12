<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceJson
{
    /**
     * Force requests to be treated as expecting JSON and ensure responses
     * return JSON content-type when possible.
     */
    public function handle(Request $request, Closure $next)
    {
        $request->headers->set('Accept', 'application/json');

        $response = $next($request);

        if (method_exists($response, 'headers')) {
            $response->headers->set('Content-Type', 'application/json');
        }

        return $response;
    }
}
