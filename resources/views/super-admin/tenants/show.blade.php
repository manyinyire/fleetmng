@extends('layouts.super-admin')

@section('title', 'Tenant Details')

@section('content')
<div class="mb-8">
    <a href="{{ route('super-admin.tenants.index') }}" class="text-blue-600 hover:text-blue-800">&larr; Back to Tenants</a>
    <h2 class="text-3xl font-bold text-gray-800 mt-4">{{ $tenant->name }}</h2>
    <p class="text-gray-600">Tenant Details and Statistics</p>
</div>

<!-- Tenant Info -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Tenant Information</h3>
        <dl class="space-y-2">
            <div class="flex justify-between">
                <dt class="text-gray-600">Email:</dt>
                <dd class="font-medium">{{ $tenant->email }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-600">Status:</dt>
                <dd>
                    <span class="px-2 py-1 text-xs rounded {{ $tenant->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ ucfirst($tenant->status) }}
                    </span>
                </dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-600">Created:</dt>
                <dd class="font-medium">{{ $tenant->created_at->format('M d, Y') }}</dd>
            </div>
        </dl>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Current Subscription</h3>
        @if($tenant->subscriptions->isNotEmpty())
            @php $sub = $tenant->subscriptions->first(); @endphp
            <dl class="space-y-2">
                <div class="flex justify-between">
                    <dt class="text-gray-600">Plan:</dt>
                    <dd class="font-medium">{{ $sub->plan->name }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-600">Status:</dt>
                    <dd class="font-medium">{{ ucfirst($sub->status) }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-gray-600">Next Billing:</dt>
                    <dd class="font-medium">{{ $sub->next_billing_date?->format('M d, Y') ?? 'N/A' }}</dd>
                </div>
            </dl>
        @else
            <p class="text-gray-500">No active subscription</p>
        @endif
    </div>
</div>

<!-- Users -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Users ({{ $tenant->users->count() }})</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead>
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($tenant->users as $user)
                <tr>
                    <td class="px-4 py-2">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2">{{ ucwords(str_replace('_', ' ', $user->role)) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
