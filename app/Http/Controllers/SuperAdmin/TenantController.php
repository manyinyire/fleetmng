<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        // Query and display comprehensive list of all tenants
        $tenants = Tenant::with(['activeSubscription.plan', 'users'])
            ->withCount('users')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('super-admin.tenants.index', compact('tenants'));
    }

    public function show(Tenant $tenant): View
    {
        $tenant->load([
            'users',
            'subscriptions.plan',
            'invoices',
            'payments',
            'paymentFailures'
        ]);

        return view('super-admin.tenants.show', compact('tenant'));
    }
}
