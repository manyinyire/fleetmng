<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;

class PlanEnforcementService
{
    protected array $resourceModels = [
        'users' => \App\Models\User::class,
        'vehicles' => \App\Models\Vehicle::class,
        'drivers' => \App\Models\Driver::class,
        'routes' => \App\Models\Route::class,
    ];

    public function canCreateResource(Tenant $tenant, string $resource): bool
    {
        $subscription = $tenant->activeSubscription;

        if (!$subscription) {
            return false;
        }

        if ($tenant->isSuspended()) {
            return false;
        }

        $plan = $subscription->plan;
        $limit = $plan->getLimit($resource);

        // No limit means unlimited
        if ($limit === null) {
            return true;
        }

        $currentCount = $this->getResourceCount($tenant, $resource);

        return $currentCount < $limit;
    }

    public function getResourceCount(Tenant $tenant, string $resource): int
    {
        $cacheKey = "tenant.{$tenant->id}.{$resource}.count";

        return Cache::remember($cacheKey, 300, function () use ($tenant, $resource) {
            if (!isset($this->resourceModels[$resource])) {
                return 0;
            }

            $model = $this->resourceModels[$resource];

            if (!class_exists($model)) {
                return 0;
            }

            return $model::where('tenant_id', $tenant->id)->count();
        });
    }

    public function getResourceLimit(Tenant $tenant, string $resource): ?int
    {
        $subscription = $tenant->activeSubscription;

        if (!$subscription) {
            return 0;
        }

        return $subscription->plan->getLimit($resource);
    }

    public function getRemainingQuota(Tenant $tenant, string $resource): ?int
    {
        $limit = $this->getResourceLimit($tenant, $resource);

        if ($limit === null) {
            return null; // Unlimited
        }

        $current = $this->getResourceCount($tenant, $resource);

        return max(0, $limit - $current);
    }

    public function clearCache(Tenant $tenant, string $resource): void
    {
        $cacheKey = "tenant.{$tenant->id}.{$resource}.count";
        Cache::forget($cacheKey);
    }

    public function hasFeature(Tenant $tenant, string $feature): bool
    {
        $subscription = $tenant->activeSubscription;

        if (!$subscription) {
            return false;
        }

        return $subscription->plan->hasFeature($feature);
    }
}
