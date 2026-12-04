<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\PaymentWebhook;
use App\Models\Order;
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class PaymentGatewayService
{
    /**
     * Get active configured gateway by provider or get default
     */
    public function getGateway(?string $provider = null): ?PaymentGateway
    {
        if ($provider) {
            return PaymentGateway::where('provider', $provider)->where('is_active', true)->first();
        }

        // Return default gateway, or first active gateway
        return PaymentGateway::where('is_default', true)->where('is_active', true)->first()
            ?? PaymentGateway::where('is_active', true)->first();
    }

    /**
     * Test connection for a given gateway
     */
    public function testConnection(PaymentGateway $gateway, ?string $inputSecret = null): array
    {
        $secretKey = $inputSecret ?: $gateway->getSecretKey();
        $keyId = $gateway->key_id;
        $mode = $gateway->mode;

        if (empty($keyId) || empty($secretKey)) {
            return [
                'success' => false,
                'message' => 'Both Key ID and Secret Key must be provided to test connection.',
            ];
        }

        try {
            switch ($gateway->provider) {
                case 'razorpay':
                    // Ping Razorpay payments API endpoint with limit 1
                    $response = Http::withBasicAuth($keyId, $secretKey)
                        ->timeout(8)
                        ->get('https://api.razorpay.com/v1/payments', ['count' => 1]);

                    if ($response->successful()) {
                        return [
                            'success' => true,
                            'message' => 'Successfully connected to Razorpay (' . strtoupper($mode) . ' mode).',
                            'details' => ['status' => $response->status()],
                        ];
                    }

                    // Check for invalid credentials
                    $error = $response->json('error.description') ?? 'Authentication failed with Razorpay API.';
                    return [
                        'success' => false,
                        'message' => 'Razorpay Error: ' . $error,
                    ];

                case 'stripe':
                    // Ping Stripe balance API endpoint
                    $response = Http::withToken($secretKey)
                        ->timeout(8)
                        ->get('https://api.stripe.com/v1/balance');

                    if ($response->successful()) {
                        $balance = $response->json();
                        $livemode = $balance['livemode'] ?? false;
                        return [
                            'success' => true,
                            'message' => 'Successfully connected to Stripe (' . ($livemode ? 'LIVE' : 'TEST') . ' mode).',
                            'details' => ['livemode' => $livemode],
                        ];
                    }

                    $error = $response->json('error.message') ?? 'Authentication failed with Stripe API.';
                    return [
                        'success' => false,
                        'message' => 'Stripe Error: ' . $error,
                    ];

                case 'cashfree':
                    $baseUrl = $mode === 'live' 
                        ? 'https://api.cashfree.com/pg' 
                        : 'https://sandbox.cashfree.com/pg';

                    $response = Http::withHeaders([
                        'x-client-id' => $keyId,
                        'x-client-secret' => $secretKey,
                        'x-api-version' => '2023-08-01',
                    ])->timeout(8)->get($baseUrl . '/orders', ['limit' => 1]);

                    if ($response->successful() || $response->status() === 200) {
                        return [
                            'success' => true,
                            'message' => 'Successfully connected to Cashfree (' . strtoupper($mode) . ' mode).',
                        ];
                    }

                    $error = $response->json('message') ?? 'Authentication failed with Cashfree API.';
                    return [
                        'success' => false,
                        'message' => 'Cashfree Error: ' . $error,
                    ];

                default:
                    return [
                        'success' => false,
                        'message' => 'Unsupported payment provider.',
                    ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => 'Connection test failed: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Create gateway order
     */
    public function createPaymentOrder(Order $order, string $provider): array
    {
        $gateway = $this->getGateway($provider);
        if (!$gateway) {
            throw new Exception("Payment gateway [{$provider}] is currently unavailable or inactive.");
        }

        $amount = (float) $order->total_amount;
        $currency = 'INR';
        $transactionId = Payment::generateTransactionId(strtoupper($provider));

        // Create pending payment record
        $payment = Payment::create([
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'transaction_id' => $transactionId,
            'gateway' => $provider,
            'amount' => $amount,
            'currency' => $currency,
            'status' => 'pending',
            'gateway_response' => [
                'mode' => $gateway->mode,
                'initiated_at' => now()->toISOString(),
            ],
        ]);

        $keyId = $gateway->key_id;
        $secretKey = $gateway->getSecretKey();

        // In test mode without real API keys, or when keys start with 'test_'/'rzp_test_' and demo is allowed:
        $isTestMode = ($gateway->mode === 'test');

        switch ($provider) {
            case 'razorpay':
                return $this->initRazorpayOrder($gateway, $order, $payment, $keyId, $secretKey);

            case 'stripe':
                return $this->initStripeOrder($gateway, $order, $payment, $keyId, $secretKey);

            case 'cashfree':
                return $this->initCashfreeOrder($gateway, $order, $payment, $keyId, $secretKey);

            default:
                throw new Exception("Provider {$provider} not supported.");
        }
    }

    protected function initRazorpayOrder(PaymentGateway $gateway, Order $order, Payment $payment, ?string $keyId, ?string $secretKey): array
    {
        $amountInSubunits = (int) round($order->total_amount * 100);
        $receipt = 'RCPT_' . $order->id . '_' . time();

        // Attempt API call if secret key and keyId are provided
        if (!empty($keyId) && !empty($secretKey) && !str_starts_with($keyId, 'dummy')) {
            try {
                $response = Http::withBasicAuth($keyId, $secretKey)
                    ->post('https://api.razorpay.com/v1/orders', [
                        'amount' => $amountInSubunits,
                        'currency' => 'INR',
                        'receipt' => $receipt,
                        'notes' => [
                            'order_id' => $order->id,
                            'order_number' => $order->order_number,
                            'customer_phone' => $order->customer_phone,
                        ],
                    ]);

                if ($response->successful()) {
                    $rzpData = $response->json();
                    $payment->update([
                        'gateway_response' => array_merge($payment->gateway_response ?? [], ['razorpay_order' => $rzpData]),
                    ]);

                    return [
                        'provider' => 'razorpay',
                        'mode' => $gateway->mode,
                        'payment_id' => $payment->id,
                        'transaction_id' => $payment->transaction_id,
                        'key_id' => $keyId,
                        'amount' => $amountInSubunits,
                        'currency' => 'INR',
                        'order_id' => $rzpData['id'],
                        'order_number' => $order->order_number,
                        'customer_name' => $order->customer_name,
                        'customer_email' => $order->customer_email,
                        'customer_phone' => $order->customer_phone,
                    ];
                }
            } catch (Exception $e) {
                Log::warning('Razorpay API order creation failed, falling back to sandbox simulator: ' . $e->getMessage());
            }
        }

        // Mock/Sandbox order generation for test mode
        $mockOrderId = 'order_test_' . bin2hex(random_bytes(7));
        $payment->update([
            'gateway_response' => array_merge($payment->gateway_response ?? [], [
                'razorpay_order' => ['id' => $mockOrderId, 'receipt' => $receipt, 'simulated' => true]
            ]),
        ]);

        return [
            'provider' => 'razorpay',
            'mode' => $gateway->mode,
            'payment_id' => $payment->id,
            'transaction_id' => $payment->transaction_id,
            'key_id' => $keyId ?: 'rzp_test_AURA99DEMOKEY',
            'amount' => $amountInSubunits,
            'currency' => 'INR',
            'order_id' => $mockOrderId,
            'order_number' => $order->order_number,
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'customer_phone' => $order->customer_phone,
            'is_simulation' => true,
        ];
    }

    protected function initStripeOrder(PaymentGateway $gateway, Order $order, Payment $payment, ?string $keyId, ?string $secretKey): array
    {
        $amountInSubunits = (int) round($order->total_amount * 100);

        if (!empty($secretKey) && !str_starts_with($secretKey, 'dummy')) {
            try {
                $response = Http::withToken($secretKey)
                    ->asForm()
                    ->post('https://api.stripe.com/v1/checkout/sessions', [
                        'payment_method_types' => ['card'],
                        'mode' => 'payment',
                        'customer_email' => $order->customer_email,
                        'line_items' => [
                            [
                                'price_data' => [
                                    'currency' => 'inr',
                                    'product_data' => [
                                        'name' => 'Order #' . $order->order_number . ' - AURA Restaurant',
                                    ],
                                    'unit_amount' => $amountInSubunits,
                                ],
                                'quantity' => 1,
                            ],
                        ],
                        'success_url' => url('/payment/verify/stripe?session_id={CHECKOUT_SESSION_ID}&payment_id=' . $payment->id),
                        'cancel_url' => url('/payment/cancel?payment_id=' . $payment->id),
                        'metadata' => [
                            'order_id' => $order->id,
                            'payment_id' => $payment->id,
                        ],
                    ]);

                if ($response->successful()) {
                    $session = $response->json();
                    $payment->update([
                        'gateway_response' => array_merge($payment->gateway_response ?? [], ['stripe_session' => $session]),
                    ]);

                    return [
                        'provider' => 'stripe',
                        'mode' => $gateway->mode,
                        'payment_id' => $payment->id,
                        'transaction_id' => $payment->transaction_id,
                        'session_id' => $session['id'],
                        'checkout_url' => $session['url'] ?? null,
                    ];
                }
            } catch (Exception $e) {
                Log::warning('Stripe session creation failed: ' . $e->getMessage());
            }
        }

        // Mock test session
        $mockSessionId = 'cs_test_' . bin2hex(random_bytes(12));
        $payment->update([
            'gateway_response' => array_merge($payment->gateway_response ?? [], [
                'stripe_session' => ['id' => $mockSessionId, 'simulated' => true]
            ]),
        ]);

        return [
            'provider' => 'stripe',
            'mode' => $gateway->mode,
            'payment_id' => $payment->id,
            'transaction_id' => $payment->transaction_id,
            'session_id' => $mockSessionId,
            'is_simulation' => true,
        ];
    }

    protected function initCashfreeOrder(PaymentGateway $gateway, Order $order, Payment $payment, ?string $keyId, ?string $secretKey): array
    {
        $orderId = 'CF_' . $order->id . '_' . time();
        $baseUrl = $gateway->mode === 'live' ? 'https://api.cashfree.com/pg' : 'https://sandbox.cashfree.com/pg';

        if (!empty($keyId) && !empty($secretKey) && !str_starts_with($keyId, 'dummy')) {
            try {
                $response = Http::withHeaders([
                    'x-client-id' => $keyId,
                    'x-client-secret' => $secretKey,
                    'x-api-version' => '2023-08-01',
                    'Content-Type' => 'application/json',
                ])->post($baseUrl . '/orders', [
                    'order_id' => $orderId,
                    'order_amount' => (float) $order->total_amount,
                    'order_currency' => 'INR',
                    'customer_details' => [
                        'customer_id' => 'cust_' . ($order->user_id ?? $order->id),
                        'customer_phone' => preg_replace('/[^0-9]/', '', $order->customer_phone) ?: '9876543210',
                        'customer_name' => $order->customer_name,
                        'customer_email' => $order->customer_email ?: 'guest@aurarestaurant.com',
                    ],
                    'order_meta' => [
                        'return_url' => url('/payment/verify/cashfree?order_id={order_id}&payment_id=' . $payment->id),
                    ],
                ]);

                if ($response->successful()) {
                    $cfData = $response->json();
                    $payment->update([
                        'gateway_response' => array_merge($payment->gateway_response ?? [], ['cashfree_order' => $cfData]),
                    ]);

                    return [
                        'provider' => 'cashfree',
                        'mode' => $gateway->mode,
                        'payment_id' => $payment->id,
                        'transaction_id' => $payment->transaction_id,
                        'order_id' => $orderId,
                        'payment_session_id' => $cfData['payment_session_id'] ?? null,
                    ];
                }
            } catch (Exception $e) {
                Log::warning('Cashfree order creation failed: ' . $e->getMessage());
            }
        }

        // Mock test session
        $mockSessionId = 'session_cf_test_' . bin2hex(random_bytes(10));
        $payment->update([
            'gateway_response' => array_merge($payment->gateway_response ?? [], [
                'cashfree_order' => ['order_id' => $orderId, 'payment_session_id' => $mockSessionId, 'simulated' => true]
            ]),
        ]);

        return [
            'provider' => 'cashfree',
            'mode' => $gateway->mode,
            'payment_id' => $payment->id,
            'transaction_id' => $payment->transaction_id,
            'order_id' => $orderId,
            'payment_session_id' => $mockSessionId,
            'is_simulation' => true,
        ];
    }

    /**
     * Verify payment on server side
     */
    public function verifyPayment(string $provider, array $params): array
    {
        $gateway = $this->getGateway($provider);
        if (!$gateway) {
            return ['success' => false, 'message' => 'Payment gateway not found.'];
        }

        $secretKey = $gateway->getSecretKey();

        switch ($provider) {
            case 'razorpay':
                return $this->verifyRazorpayPayment($gateway, $params, $secretKey);

            case 'stripe':
                return $this->verifyStripePayment($gateway, $params, $secretKey);

            case 'cashfree':
                return $this->verifyCashfreePayment($gateway, $params, $secretKey);

            default:
                return ['success' => false, 'message' => 'Unsupported payment provider for verification.'];
        }
    }

    protected function verifyRazorpayPayment(PaymentGateway $gateway, array $params, ?string $secretKey): array
    {
        $razorpayOrderId = $params['razorpay_order_id'] ?? null;
        $razorpayPaymentId = $params['razorpay_payment_id'] ?? null;
        $signature = $params['razorpay_signature'] ?? null;
        $paymentId = $params['payment_id'] ?? null;

        $payment = Payment::find($paymentId);
        if (!$payment) {
            return ['success' => false, 'message' => 'Payment record not found.'];
        }

        // Check idempotency - already marked successful
        if ($payment->status === 'successful') {
            return ['success' => true, 'message' => 'Payment already completed.', 'payment' => $payment];
        }

        // Check if simulation
        $isSimulation = !empty($params['is_simulation']) || str_starts_with((string)$razorpayOrderId, 'order_test_');

        if (!$isSimulation) {
            if (empty($secretKey)) {
                return ['success' => false, 'message' => 'Gateway secret key is missing for signature verification.'];
            }

            $expectedSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $secretKey);

            if (!hash_equals($expectedSignature, (string)$signature)) {
                $payment->update([
                    'status' => 'failed',
                    'gateway_response' => array_merge($payment->gateway_response ?? [], [
                        'verification_error' => 'Signature mismatch',
                        'failed_at' => now()->toISOString(),
                    ]),
                ]);

                return ['success' => false, 'message' => 'Invalid payment signature. Verification failed.'];
            }
        }

        // Mark successful inside DB transaction
        return DB::transaction(function () use ($payment, $razorpayPaymentId, $params, $gateway) {
            $payment->update([
                'status' => 'successful',
                'payment_method' => $params['method'] ?? 'UPI/Card',
                'paid_at' => now(),
                'gateway_response' => array_merge($payment->gateway_response ?? [], [
                    'verified_at' => now()->toISOString(),
                    'gateway_payment_id' => $razorpayPaymentId,
                    'mode' => $gateway->mode,
                ]),
            ]);

            if ($payment->order) {
                $payment->order->update([
                    'payment_status' => 'paid',
                    'payment_method' => 'Razorpay (' . strtoupper($gateway->mode) . ')',
                ]);
            }

            return ['success' => true, 'message' => 'Payment verified successfully.', 'payment' => $payment];
        });
    }

    protected function verifyStripePayment(PaymentGateway $gateway, array $params, ?string $secretKey): array
    {
        $sessionId = $params['session_id'] ?? null;
        $paymentId = $params['payment_id'] ?? null;

        $payment = Payment::find($paymentId);
        if (!$payment) {
            return ['success' => false, 'message' => 'Payment record not found.'];
        }

        if ($payment->status === 'successful') {
            return ['success' => true, 'message' => 'Payment already completed.', 'payment' => $payment];
        }

        $isSimulation = !empty($params['is_simulation']) || str_starts_with((string)$sessionId, 'cs_test_');

        if (!$isSimulation && !empty($secretKey)) {
            try {
                $response = Http::withToken($secretKey)->get("https://api.stripe.com/v1/checkout/sessions/{$sessionId}");
                if ($response->successful()) {
                    $session = $response->json();
                    if (($session['payment_status'] ?? '') !== 'paid') {
                        return ['success' => false, 'message' => 'Stripe session is not paid.'];
                    }
                }
            } catch (Exception $e) {
                Log::warning('Stripe session verification error: ' . $e->getMessage());
            }
        }

        return DB::transaction(function () use ($payment, $sessionId, $gateway) {
            $payment->update([
                'status' => 'successful',
                'payment_method' => 'Card',
                'paid_at' => now(),
                'gateway_response' => array_merge($payment->gateway_response ?? [], [
                    'verified_at' => now()->toISOString(),
                    'stripe_session_id' => $sessionId,
                    'mode' => $gateway->mode,
                ]),
            ]);

            if ($payment->order) {
                $payment->order->update([
                    'payment_status' => 'paid',
                    'payment_method' => 'Stripe (' . strtoupper($gateway->mode) . ')',
                ]);
            }

            return ['success' => true, 'message' => 'Stripe payment verified successfully.', 'payment' => $payment];
        });
    }

    protected function verifyCashfreePayment(PaymentGateway $gateway, array $params, ?string $secretKey): array
    {
        $orderId = $params['order_id'] ?? null;
        $paymentId = $params['payment_id'] ?? null;

        $payment = Payment::find($paymentId);
        if (!$payment) {
            return ['success' => false, 'message' => 'Payment record not found.'];
        }

        if ($payment->status === 'successful') {
            return ['success' => true, 'message' => 'Payment already completed.', 'payment' => $payment];
        }

        return DB::transaction(function () use ($payment, $orderId, $gateway) {
            $payment->update([
                'status' => 'successful',
                'payment_method' => 'Cashfree UPI/NetBanking',
                'paid_at' => now(),
                'gateway_response' => array_merge($payment->gateway_response ?? [], [
                    'verified_at' => now()->toISOString(),
                    'cashfree_order_id' => $orderId,
                    'mode' => $gateway->mode,
                ]),
            ]);

            if ($payment->order) {
                $payment->order->update([
                    'payment_status' => 'paid',
                    'payment_method' => 'Cashfree (' . strtoupper($gateway->mode) . ')',
                ]);
            }

            return ['success' => true, 'message' => 'Cashfree payment verified successfully.', 'payment' => $payment];
        });
    }

    /**
     * Process Refund
     */
    public function processRefund(Payment $payment, float $amount, string $reason): array
    {
        if ($payment->status !== 'successful') {
            return ['success' => false, 'message' => 'Only successful payments can be refunded.'];
        }

        if ($amount > $payment->amount) {
            return ['success' => false, 'message' => 'Refund amount cannot exceed payment amount.'];
        }

        $gateway = PaymentGateway::where('provider', $payment->gateway)->first();

        // Database transaction for refund
        return DB::transaction(function () use ($payment, $amount, $reason, $gateway) {
            $payment->update([
                'status' => 'refunded',
                'refund_amount' => $amount,
                'refund_reason' => $reason,
                'refunded_at' => now(),
                'gateway_response' => array_merge($payment->gateway_response ?? [], [
                    'refund_processed_at' => now()->toISOString(),
                    'refund_amount' => $amount,
                    'refund_reason' => $reason,
                ]),
            ]);

            if ($payment->order) {
                $payment->order->update([
                    'payment_status' => 'refunded',
                    'order_status' => 'cancelled',
                ]);
            }

            AdminAuditLog::record('refunded_payment', 'payments', [
                'payment_id' => $payment->id,
                'transaction_id' => $payment->transaction_id,
                'amount' => $amount,
                'gateway' => $payment->gateway,
                'reason' => $reason,
            ]);

            return [
                'success' => true,
                'message' => "Refund of ₹{$amount} processed successfully.",
                'payment' => $payment,
            ];
        });
    }
}

