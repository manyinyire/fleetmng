@extends('layouts.super-admin')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Dashboard</h2>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm font-medium">Total Tenants</h3>
        <p class="text-3xl font-bold text-gray-800 mt-2">{{ $stats['total_tenants'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm font-medium">Active Tenants</h3>
        <p class="text-3xl font-bold text-green-600 mt-2">{{ $stats['active_tenants'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm font-medium">Suspended Tenants</h3>
        <p class="text-3xl font-bold text-red-600 mt-2">{{ $stats['suspended_tenants'] }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-gray-500 text-sm font-medium">Payment Failures (30d)</h3>
        <p class="text-3xl font-bold text-orange-600 mt-2">{{ $stats['payment_failures'] }}</p>
    </div>
</div>

<!-- Charts -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Tenant Growth Chart -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Tenant Growth (Last 12 Months)</h3>
        <canvas id="tenantGrowthChart"></canvas>
    </div>

    <!-- Payment Failures -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Payment Failures</h3>
        <div id="paymentFailures" class="space-y-4">
            <p class="text-gray-500">Loading...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Fetch and render Tenant Growth Chart
    fetch('/api/super-admin/dashboard/tenant-growth')
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('tenantGrowthChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels, // Month names only (e.g., "Jan", "Feb")
                    datasets: [{
                        label: 'New Tenants',
                        data: data.data,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        });

    // Fetch and display Payment Failures (actual data from payment gateway)
    fetch('/api/super-admin/dashboard/payment-failures')
        .then(response => response.json())
        .then(data => {
            const container = document.getElementById('paymentFailures');

            if (data.failures.length === 0) {
                container.innerHTML = '<p class="text-gray-500">No payment failures in the last 30 days.</p>';
                return;
            }

            let html = `
                <div class="mb-4 p-4 bg-gray-50 rounded">
                    <p class="text-sm text-gray-600">Total Failures: <span class="font-semibold">${data.total_count}</span></p>
                    <p class="text-sm text-gray-600">Total Amount: <span class="font-semibold">$${parseFloat(data.total_amount).toFixed(2)}</span></p>
                </div>
            `;

            data.failures.forEach(failure => {
                html += `
                    <div class="border-l-4 border-red-500 pl-4 py-2">
                        <p class="font-medium text-gray-800">${failure.tenant_name}</p>
                        <p class="text-sm text-gray-600">Amount: $${parseFloat(failure.amount).toFixed(2)}</p>
                        <p class="text-sm text-red-600">${failure.error_message}</p>
                        <p class="text-xs text-gray-400">${failure.failed_at}</p>
                    </div>
                `;
            });

            container.innerHTML = html;
        });
});
</script>
@endpush
