@extends('layouts.super-admin')

@section('title', 'Subscriptions Management')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Subscriptions Management</h2>
    <p class="text-gray-600 mt-2">Manage tenant subscriptions and billing</p>
</div>

<!-- Subscriptions Table -->
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tenant</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Start Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Next Billing</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trial Ends</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($subscriptions as $subscription)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-medium text-gray-900">{{ $subscription['tenant']->name }}</div>
                    <div class="text-sm text-gray-500">{{ $subscription['tenant']->email }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="font-medium text-gray-900">{{ $subscription['plan']->name }}</div>
                    <div class="text-sm text-gray-500">
                        @if($subscription['plan']->isFree())
                            Free Plan
                        @else
                            ${{ number_format($subscription['plan']->price, 2) }}/{{ $subscription['plan']->billing_cycle }}
                        @endif
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full
                        {{ $subscription['status'] === 'active' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $subscription['status'] === 'trialing' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $subscription['status'] === 'past_due' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $subscription['status'] === 'suspended' ? 'bg-red-100 text-red-800' : '' }}
                        {{ $subscription['status'] === 'cancelled' ? 'bg-gray-100 text-gray-800' : '' }}">
                        {{ ucfirst($subscription['status']) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    {{ $subscription['start_date']->format('M d, Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    @if($subscription['next_billing_date'])
                        {{ $subscription['next_billing_date']->format('M d, Y') }}
                    @else
                        <span class="text-gray-400">N/A (Free Plan)</span>
                    @endif
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    @if($subscription['trial_ends_at'])
                        {{ $subscription['trial_ends_at']->format('M d, Y') }}
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-6 py-4 text-center text-gray-500">No subscriptions found</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="mt-6">
    {{ $subscriptions->links() }}
</div>

<!-- Billing Logic Explanation -->
<div class="mt-8 bg-blue-50 border-l-4 border-blue-400 p-4">
    <h3 class="text-lg font-semibold text-blue-800 mb-2">Billing Logic:</h3>
    <ul class="list-disc list-inside text-sm text-blue-700 space-y-1">
        <li><strong>Free Subscriptions:</strong> Only display Start Date, no End Date or Next Billing</li>
        <li><strong>Paid Subscriptions:</strong> Start Date + Next Billing Date (one month from start)</li>
        <li><strong>Invoice Generation:</strong> Auto-created 7 days before Next Billing Date</li>
        <li><strong>Successful Payment:</strong> Next Billing Date increments by one month</li>
        <li><strong>Failed/Missed Payment:</strong> Account is auto-suspended and email notification sent</li>
    </ul>
</div>
@endsection
