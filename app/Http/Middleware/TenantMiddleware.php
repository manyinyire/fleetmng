<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Set tenant context based on user or subdomain
        if ($user = $request->user()) {
            if ($user->tenant) {
                config(['app.current_tenant' => $user->tenant]);
            }
        }

        return $next($request);
    }
}
