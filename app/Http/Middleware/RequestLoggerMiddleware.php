<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RequestLoggerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $start = microtime(true);
        $response = $next($request);
        $duration = microtime(true) - $start;

        $user = $request->user() ? $request->user()->id : null;

        Log::info('api.request', [
            'method' => $request->method(),
            'path' => $request->path(),
            'user_id' => $user,
            'duration_ms' => round($duration * 1000, 2),
            'ip' => $request->ip(),
        ]);

        return $response;
    }
}
