<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Notifications\AccountSuspendedNotification;
use Illuminate\Console\Command;

class SuspendOverdueSubscriptionsCommand extends Command
{
    protected $signature = 'subscriptions:suspend-overdue';
    protected $description = 'Suspend accounts with overdue payments';

    public function handle(): int
    {
        $this->info('Checking for overdue subscriptions...');

        // Find subscriptions that are overdue
        $subscriptions = Subscription::whereIn('status', ['active', 'past_due'])
            ->whereNotNull('next_billing_date')
            ->with(['plan', 'tenant', 'invoices'])
            ->get()
            ->filter(function ($subscription) {
                return $subscription->isOverdue();
            });

        $suspended = 0;

        foreach ($subscriptions as $subscription) {
            $tenant = $subscription->tenant;

            // Skip if already suspended
            if ($tenant->isSuspended()) {
                continue;
            }

            $this->info("Suspending tenant: {$tenant->name}");

            // Suspend the tenant account
            $tenant->suspend('Payment overdue - billing date passed without payment');

            // Send suspension notification
            $tenant->notify(new AccountSuspendedNotification($tenant));

            $this->info("Tenant {$tenant->name} suspended and notification sent.");

            $suspended++;
        }

        $this->info("Suspended {$suspended} accounts.");

        return Command::SUCCESS;
    }
}
