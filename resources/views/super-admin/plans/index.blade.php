@extends('layouts.super-admin')

@section('title', 'Plan Configuration')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Plan Configuration</h2>
    <p class="text-gray-600 mt-2">Configure plans and enforce limits across all tenants</p>
</div>

<!-- Plans Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($plans as $plan)
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="flex justify-between items-start mb-4">
                <h3 class="text-2xl font-bold text-gray-800">{{ $plan->name }}</h3>
                <span class="px-2 py-1 text-xs rounded {{ $plan->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                    {{ $plan->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>

            <div class="mb-4">
                <span class="text-3xl font-bold text-gray-900">
                    @if($plan->isFree())
                        Free
                    @else
                        ${{ number_format($plan->price, 2) }}
                    @endif
                </span>
                @if(!$plan->isFree())
                    <span class="text-gray-600">/{{ $plan->billing_cycle }}</span>
                @endif
            </div>

            <p class="text-gray-600 mb-6">{{ $plan->description }}</p>

            <!-- Plan Limits -->
            <div class="space-y-2 mb-6">
                <h4 class="font-semibold text-gray-700">Resource Limits:</h4>
                <div class="text-sm text-gray-600 space-y-1">
                    <div class="flex justify-between">
                        <span>Users:</span>
                        <span class="font-medium">{{ $plan->max_users ?? 'Unlimited' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Vehicles:</span>
                        <span class="font-medium">{{ $plan->max_vehicles ?? 'Unlimited' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Drivers:</span>
                        <span class="font-medium">{{ $plan->max_drivers ?? 'Unlimited' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Routes:</span>
                        <span class="font-medium">{{ $plan->max_routes ?? 'Unlimited' }}</span>
                    </div>
                </div>
            </div>

            <!-- Subscription Count -->
            <div class="pt-4 border-t border-gray-200">
                <p class="text-sm text-gray-600">
                    <span class="font-semibold">{{ $plan->subscriptions_count }}</span> active subscriptions
                </p>
            </div>

            <!-- Edit Button -->
            <button onclick="editPlan({{ $plan->id }})" class="mt-4 w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Edit Plan
            </button>
        </div>
    </div>
    @endforeach
</div>

<!-- Info Box -->
<div class="mt-8 bg-green-50 border-l-4 border-green-400 p-4">
    <h3 class="text-lg font-semibold text-green-800 mb-2">Plan Enforcement:</h3>
    <ul class="list-disc list-inside text-sm text-green-700 space-y-1">
        <li>All plan limits are enforced in real-time across the system</li>
        <li>Changes to plan configuration are immediately applied to all existing tenants</li>
        <li>Tenants will be blocked from creating resources that exceed their plan limits</li>
        <li>Cache is automatically cleared when plan configuration changes</li>
    </ul>
</div>
@endsection

@push('scripts')
<script>
function editPlan(planId) {
    // This would open a modal or redirect to an edit page
    alert('Plan editing functionality - Plan ID: ' + planId + '\n\nChanges will be immediately applied to all tenants using this plan.');
}
</script>
@endpush
