<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use App\Services\PaymentService;
use Illuminate\Console\Command;

class GenerateInvoicesCommand extends Command
{
    protected $signature = 'invoices:generate';
    protected $description = 'Generate invoices 7 days before billing date';

    public function __construct(
        protected PaymentService $paymentService
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('Checking for subscriptions that need invoice generation...');

        // Get all active subscriptions that need invoices
        $subscriptions = Subscription::whereIn('status', ['active', 'trialing'])
            ->whereNotNull('next_billing_date')
            ->with('plan')
            ->get()
            ->filter(function ($subscription) {
                return $subscription->shouldGenerateInvoice();
            });

        $count = 0;

        foreach ($subscriptions as $subscription) {
            if ($subscription->plan->isFree()) {
                continue;
            }

            $this->info("Generating invoice for tenant: {$subscription->tenant->name}");

            $invoice = $this->paymentService->generateInvoice($subscription);

            $this->info("Invoice {$invoice->invoice_number} generated successfully.");

            $count++;
        }

        $this->info("Generated {$count} invoices.");

        return Command::SUCCESS;
    }
}
