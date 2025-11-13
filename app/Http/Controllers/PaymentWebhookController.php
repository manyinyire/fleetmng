<?php

namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function handle(Request $request): JsonResponse
    {
        // Verify webhook signature (implement based on your payment gateway)
        // For Stripe: $this->verifyStripeSignature($request);

        $event = $request->input('type');
        $data = $request->input('data');

        try {
            switch ($event) {
                case 'payment.succeeded':
                case 'charge.succeeded':
                    $this->paymentService->processPaymentSuccess([
                        'transaction_id' => $data['id'] ?? $data['transaction_id'],
                        'invoice_id' => $data['invoice_id'] ?? $data['metadata']['invoice_id'],
                        'tenant_id' => $data['tenant_id'] ?? $data['metadata']['tenant_id'],
                        'amount' => $data['amount'] ?? 0,
                        'gateway' => 'stripe',
                        'response' => $data,
                    ]);
                    break;

                case 'payment.failed':
                case 'charge.failed':
                    $this->paymentService->processPaymentFailure([
                        'transaction_id' => $data['id'] ?? $data['transaction_id'],
                        'invoice_id' => $data['invoice_id'] ?? $data['metadata']['invoice_id'] ?? null,
                        'tenant_id' => $data['tenant_id'] ?? $data['metadata']['tenant_id'],
                        'amount' => $data['amount'] ?? 0,
                        'error_message' => $data['failure_message'] ?? $data['error_message'] ?? 'Payment failed',
                        'error_code' => $data['failure_code'] ?? $data['error_code'] ?? null,
                        'response' => $data,
                    ]);
                    break;

                default:
                    Log::info('Unhandled webhook event', ['event' => $event]);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('Webhook processing error', [
                'event' => $event,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    protected function verifyStripeSignature(Request $request): void
    {
        $signature = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        // Implement Stripe signature verification
        // Throw exception if signature is invalid
    }
}
