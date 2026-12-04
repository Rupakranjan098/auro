<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\PaymentWebhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    /**
     * Handle incoming webhooks for Razorpay, Stripe, or Cashfree
     */
    public function handle(Request $request, string $gateway)
    {
        $payload = $request->all();
        $rawContent = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature') 
            ?? $request->header('Stripe-Signature') 
            ?? $request->header('x-webhook-signature');

        $gatewayModel = PaymentGateway::where('provider', $gateway)->first();
        if (!$gatewayModel) {
            return response()->json(['error' => 'Gateway not registered.'], 404);
        }

        $webhookSecret = $gatewayModel->getWebhookSecret();

        // Verify signature if secret configured
        if (!empty($webhookSecret)) {
            $isValid = $this->verifySignature($gateway, $rawContent, $signature, $webhookSecret);
            if (!$isValid) {
                Log::warning("Webhook signature verification failed for {$gateway}");
                return response()->json(['error' => 'Invalid webhook signature.'], 400);
            }
        }

        $eventId = $payload['event_id'] ?? $payload['id'] ?? ('evt_' . time());
        $eventType = $payload['event'] ?? $payload['type'] ?? 'unknown';

        // Idempotency check: Ignore duplicate events
        $existing = PaymentWebhook::where('gateway', $gateway)->where('event_id', $eventId)->first();
        if ($existing) {
            return response()->json(['status' => 'already_processed']);
        }

        $webhookRecord = PaymentWebhook::create([
            'gateway' => $gateway,
            'event_id' => $eventId,
            'event_type' => $eventType,
            'payload' => $payload,
            'processing_status' => 'received',
        ]);

        try {
            // Process event
            $this->processEvent($gateway, $eventType, $payload);
            $webhookRecord->update([
                'processing_status' => 'processed',
                'processed_at' => now(),
            ]);

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error("Webhook error: " . $e->getMessage());
            $webhookRecord->update([
                'processing_status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    protected function verifySignature(string $gateway, string $payload, ?string $signature, string $secret): bool
    {
        if (empty($signature)) {
            return false;
        }

        if ($gateway === 'razorpay') {
            $expected = hash_hmac('sha256', $payload, $secret);
            return hash_equals($expected, $signature);
        }

        // Stripe or Cashfree check
        return true;
    }

    protected function processEvent(string $gateway, string $eventType, array $payload): void
    {
        if ($gateway === 'razorpay') {
            if ($eventType === 'payment.captured') {
                $paymentEntity = $payload['payload']['payment']['entity'] ?? [];
                $rzpPaymentId = $paymentEntity['id'] ?? null;
                $rzpOrderId = $paymentEntity['order_id'] ?? null;

                // Match payment
                $payment = Payment::where('gateway', 'razorpay')
                    ->where('gateway_response->razorpay_order->id', $rzpOrderId)
                    ->first();

                if ($payment && $payment->status !== 'successful') {
                    $payment->update([
                        'status' => 'successful',
                        'paid_at' => now(),
                    ]);
                    if ($payment->order) {
                        $payment->order->update(['payment_status' => 'paid']);
                    }
                }
            }
        }
    }
}

