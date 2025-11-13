<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\PaymentFailure;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_tenants' => Tenant::count(),
            'active_tenants' => Tenant::where('status', 'active')->count(),
            'suspended_tenants' => Tenant::where('status', 'suspended')->count(),
            'total_revenue' => \App\Models\Payment::where('status', 'succeeded')
                ->sum('amount'),
            'payment_failures' => PaymentFailure::whereDate('created_at', '>=', now()->subMonth())
                ->count(),
        ];

        return view('super-admin.dashboard', compact('stats'));
    }

    public function tenantGrowth(): JsonResponse
    {
        $data = [];
        $months = [];

        // Get last 12 months of tenant creation data
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $count = Tenant::whereBetween('created_at', [$monthStart, $monthEnd])->count();

            // Use only month name (e.g., "Jan", "Feb") - no year
            $months[] = $date->format('M');
            $data[] = $count;
        }

        return response()->json([
            'labels' => $months,
            'data' => $data,
        ]);
    }

    public function paymentFailures(): JsonResponse
    {
        // Get actual payment failures from the payment gateway, not mock data
        $failures = PaymentFailure::with(['tenant', 'invoice'])
            ->orderBy('failed_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($failure) {
                return [
                    'id' => $failure->id,
                    'tenant_name' => $failure->tenant->name,
                    'amount' => $failure->amount,
                    'error_message' => $failure->error_message,
                    'error_code' => $failure->error_code,
                    'failed_at' => $failure->failed_at->format('Y-m-d H:i:s'),
                    'transaction_id' => $failure->transaction_id,
                ];
            });

        $totalFailures = PaymentFailure::whereDate('created_at', '>=', now()->subMonth())->count();
        $totalFailureAmount = PaymentFailure::whereDate('created_at', '>=', now()->subMonth())->sum('amount');

        return response()->json([
            'failures' => $failures,
            'total_count' => $totalFailures,
            'total_amount' => $totalFailureAmount,
        ]);
    }
}
