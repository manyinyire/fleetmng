<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(): View
    {
        // Get all subscriptions with proper billing logic
        $subscriptions = Subscription::with(['tenant', 'plan'])
            ->orderBy('created_at', 'desc')
            ->paginate(30);

        // Apply billing logic for each subscription
        $subscriptions->getCollection()->transform(function ($subscription) {
            return [
                'id' => $subscription->id,
                'tenant' => $subscription->tenant,
                'plan' => $subscription->plan,
                'status' => $subscription->status,
                // Start Date: when subscription was created
                'start_date' => $subscription->start_date,
                // Free plans: no end date
                // Paid plans: end_date only if subscription is cancelled
                'end_date' => $subscription->plan->isFree() ? null : $subscription->end_date,
                // Next Billing Date: calculated as one month from start date (only for paid)
                'next_billing_date' => $subscription->plan->isFree() ? null : $subscription->next_billing_date,
                // Trial Ends: if subscription is on trial
                'trial_ends_at' => $subscription->trial_ends_at,
                'created_at' => $subscription->created_at,
            ];
        });

        return view('super-admin.subscriptions.index', compact('subscriptions'));
    }
}
