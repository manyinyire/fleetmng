<?php

namespace App\Http\Middleware;

use App\Services\PlanEnforcementService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnforcePlanLimits
{
    public function __construct(
        protected PlanEnforcementService $planEnforcement
    ) {}

    public function handle(Request $request, Closure $next, string $resource): Response
    {
        $user = $request->user();

        if (!$user || !$user->tenant) {
            return $next($request);
        }

        $tenant = $user->tenant;

        if (!$this->planEnforcement->canCreateResource($tenant, $resource)) {
            return response()->json([
                'message' => 'Plan limit reached. Please upgrade your plan to add more ' . $resource . '.',
                'limit_reached' => true,
            ], 403);
        }

        return $next($request);
    }
}
