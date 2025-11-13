<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController;
use App\Http\Controllers\SuperAdmin\TenantController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\SuperAdmin\SubscriptionController;
use App\Http\Controllers\SuperAdmin\PlanController;

Route::get('/', function () {
    return view('welcome');
});

// Super Admin Routes
Route::prefix('super-admin')->middleware(['auth', 'super_admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('super-admin.dashboard');

    // Tenant Management
    Route::get('/tenants', [TenantController::class, 'index'])->name('super-admin.tenants.index');
    Route::get('/tenants/{tenant}', [TenantController::class, 'show'])->name('super-admin.tenants.show');

    // User Management
    Route::get('/users', [UserController::class, 'index'])->name('super-admin.users.index');

    // Subscription Management
    Route::get('/subscriptions', [SubscriptionController::class, 'index'])->name('super-admin.subscriptions.index');

    // Plan Management
    Route::get('/plans', [PlanController::class, 'index'])->name('super-admin.plans.index');
    Route::put('/plans/{plan}', [PlanController::class, 'update'])->name('super-admin.plans.update');
});

// API Routes for Dashboard
Route::prefix('api/super-admin')->middleware(['auth', 'super_admin'])->group(function () {
    Route::get('/dashboard/tenant-growth', [DashboardController::class, 'tenantGrowth']);
    Route::get('/dashboard/payment-failures', [DashboardController::class, 'paymentFailures']);
});
