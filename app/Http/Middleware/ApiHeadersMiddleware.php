<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiHeadersMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $resp = $next($request);

        $resp->headers->set('X-Content-Type-Options', 'nosniff');
        $resp->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');

        if ($request->hasHeader('Idempotency-Key')) {
            $resp->headers->set('Idempotency-Key', $request->header('Idempotency-Key'));
        }

        return $resp;
    }
}
