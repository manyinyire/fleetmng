<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $plans = Plan::withCount('subscriptions')
            ->orderBy('price', 'asc')
            ->get();

        return view('super-admin.plans.index', compact('plans'));
    }

    public function update(Request $request, Plan $plan): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'is_free' => 'sometimes|boolean',
            'features' => 'sometimes|array',
            'max_users' => 'sometimes|nullable|integer|min:0',
            'max_vehicles' => 'sometimes|nullable|integer|min:0',
            'max_drivers' => 'sometimes|nullable|integer|min:0',
            'max_routes' => 'sometimes|nullable|integer|min:0',
            'is_active' => 'sometimes|boolean',
        ]);

        $plan->update($validated);

        // Clear cache for all tenants using this plan to apply changes immediately
        $this->applyPlanChangesToTenants($plan);

        return response()->json([
            'message' => 'Plan updated successfully and applied to all tenants.',
            'plan' => $plan,
        ]);
    }

    protected function applyPlanChangesToTenants(Plan $plan): void
    {
        // Get all subscriptions using this plan
        $subscriptions = Subscription::where('plan_id', $plan->id)
            ->where('status', 'active')
            ->with('tenant')
            ->get();

        // Clear plan enforcement cache for each tenant to apply new limits immediately
        foreach ($subscriptions as $subscription) {
            $tenant = $subscription->tenant;

            // Clear all resource count caches
            foreach (['users', 'vehicles', 'drivers', 'routes'] as $resource) {
                Cache::forget("tenant.{$tenant->id}.{$resource}.count");
            }

            // Clear plan cache
            Cache::forget("tenant.{$tenant->id}.plan");
        }
    }
}
