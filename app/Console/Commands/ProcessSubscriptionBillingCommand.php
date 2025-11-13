<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;

class ProcessSubscriptionBillingCommand extends Command
{
    protected $signature = 'subscriptions:process-billing';
    protected $description = 'Process subscription billing and update dates';

    public function handle(): int
    {
        $this->info('Processing subscription billing...');

        // Check for subscriptions with past billing dates
        $subscriptions = Subscription::where('status', 'active')
            ->whereNotNull('next_billing_date')
            ->where('next_billing_date', '<=', now())
            ->with(['plan', 'invoices'])
            ->get();

        $processed = 0;

        foreach ($subscriptions as $subscription) {
            if ($subscription->plan->isFree()) {
                continue;
            }

            $this->info("Processing billing for tenant: {$subscription->tenant->name}");

            // Check if there's a paid invoice for this billing date
            $paidInvoice = $subscription->invoices()
                ->where('status', 'paid')
                ->where('due_date', $subscription->next_billing_date)
                ->exists();

            if ($paidInvoice) {
                // Payment successful - increment billing date
                $subscription->incrementBillingDate();
                $this->info("Billing date incremented for tenant: {$subscription->tenant->name}");
            } else {
                // Payment not received - will be handled by suspension command
                $this->warn("No payment found for tenant: {$subscription->tenant->name}");
            }

            $processed++;
        }

        $this->info("Processed {$processed} subscriptions.");

        return Command::SUCCESS;
    }
}
