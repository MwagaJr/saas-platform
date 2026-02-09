<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantScope
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated via Sanctum
        if (! $request->user()) {
            return response()->json([
                'error' => 'Unauthorized'
            ], 401);
        }

        // Bind tenant_id globally
        app()->instance('tenant_id', $request->user()->tenant_id);

        return $next($request);
    }
}
