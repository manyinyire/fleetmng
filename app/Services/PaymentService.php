<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentFailure;
use App\Models\Subscription;
use App\Notifications\PaymentFailedNotification;
use App\Notifications\InvoiceGeneratedNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    public function processPaymentSuccess(array $data): void
    {
        DB::transaction(function () use ($data) {
            $payment = Payment::where('transaction_id', $data['transaction_id'])->first();

            if (!$payment) {
                $payment = Payment::create([
                    'invoice_id' => $data['invoice_id'],
                    'tenant_id' => $data['tenant_id'],
                    'transaction_id' => $data['transaction_id'],
                    'payment_gateway' => $data['gateway'] ?? 'stripe',
                    'amount' => $data['amount'],
                    'status' => 'succeeded',
                    'gateway_response' => $data['response'] ?? null,
                ]);
            } else {
                $payment->update([
                    'status' => 'succeeded',
                    'gateway_response' => $data['response'] ?? null,
                ]);
            }

            $invoice = $payment->invoice;
            $invoice->markAsPaid();

            // Increment billing date
            $subscription = $invoice->subscription;
            $subscription->incrementBillingDate();

            // Activate tenant if suspended
            if ($invoice->tenant->isSuspended()) {
                $invoice->tenant->activate();
            }

            Log::info('Payment processed successfully', [
                'payment_id' => $payment->id,
                'invoice_id' => $invoice->id,
                'tenant_id' => $invoice->tenant_id,
            ]);
        });
    }

    public function processPaymentFailure(array $data): void
    {
        DB::transaction(function () use ($data) {
            $payment = Payment::where('transaction_id', $data['transaction_id'])->first();

            if ($payment) {
                $payment->update([
                    'status' => 'failed',
                    'error_message' => $data['error_message'] ?? null,
                    'error_code' => $data['error_code'] ?? null,
                    'gateway_response' => $data['response'] ?? null,
                ]);

                $invoice = $payment->invoice;
                $invoice->markAsFailed();
            }

            // Record payment failure
            $failure = PaymentFailure::create([
                'tenant_id' => $data['tenant_id'],
                'invoice_id' => $data['invoice_id'] ?? null,
                'payment_id' => $payment->id ?? null,
                'transaction_id' => $data['transaction_id'] ?? null,
                'amount' => $data['amount'],
                'error_message' => $data['error_message'] ?? 'Payment failed',
                'error_code' => $data['error_code'] ?? null,
                'gateway_response' => $data['response'] ?? null,
                'failed_at' => now(),
            ]);

            // Send notification to tenant
            $tenant = $failure->tenant;
            $tenant->notify(new PaymentFailedNotification($failure));

            $failure->update(['notified' => true]);

            Log::warning('Payment failed', [
                'failure_id' => $failure->id,
                'tenant_id' => $tenant->id,
                'error' => $data['error_message'] ?? 'Unknown error',
            ]);
        });
    }

    public function generateInvoice(Subscription $subscription): Invoice
    {
        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'tenant_id' => $subscription->tenant_id,
            'subscription_id' => $subscription->id,
            'amount' => $subscription->plan->price,
            'status' => 'pending',
            'due_date' => $subscription->next_billing_date,
        ]);

        // Send invoice notification
        $subscription->tenant->notify(new InvoiceGeneratedNotification($invoice));

        $invoice->update(['sent_at' => now()]);

        Log::info('Invoice generated', [
            'invoice_id' => $invoice->id,
            'tenant_id' => $subscription->tenant_id,
        ]);

        return $invoice;
    }
}
