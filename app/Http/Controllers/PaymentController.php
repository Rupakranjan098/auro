<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected PaymentGatewayService $paymentService;

    public function __construct(PaymentGatewayService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Show Payment Checkout Page & Initialize Payment Order
     */
    public function initiate(Request $request)
    {
        $orderId = $request->query('order_id');
        $gatewayProvider = $request->query('gateway');

        $order = Order::with('items')->findOrFail($orderId);

        if ($order->payment_status === 'paid') {
            return redirect()->route('order.confirmation', ['orderNumber' => $order->order_number])
                ->with('info', 'This order is already paid.');
        }

        $gateway = $this->paymentService->getGateway($gatewayProvider);
        if (!$gateway) {
            return redirect()->route('checkout')->with('error', "Payment gateway [{$gatewayProvider}] is not available.");
        }

        try {
            $paymentData = $this->paymentService->createPaymentOrder($order, $gateway->provider);
            $payment = Payment::find($paymentData['payment_id']);

            return view('pages.payment-checkout', compact('order', 'gateway', 'paymentData', 'payment'));
        } catch (\Exception $e) {
            Log::error('Payment initiation error: ' . $e->getMessage());
            return redirect()->route('checkout')->with('error', 'Unable to initiate payment: ' . $e->getMessage());
        }
    }

    /**
     * Verify Razorpay Payment Callback
     */
    public function verifyRazorpay(Request $request)
    {
        $validated = $request->validate([
            'razorpay_payment_id' => 'required|string',
            'razorpay_order_id' => 'required|string',
            'razorpay_signature' => 'nullable|string',
            'payment_id' => 'required|exists:payments,id',
            'is_simulation' => 'nullable|boolean',
        ]);

        $result = $this->paymentService->verifyPayment('razorpay', $validated);

        if ($result['success']) {
            session()->forget('cart');
            return response()->json([
                'success' => true,
                'redirect_url' => route('payment.success', ['payment_id' => $validated['payment_id']]),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $result['message'],
            'redirect_url' => route('payment.failed', ['payment_id' => $validated['payment_id'], 'reason' => $result['message']]),
        ], 400);
    }

    /**
     * Verify Stripe Payment Callback
     */
    public function verifyStripe(Request $request)
    {
        $sessionId = $request->query('session_id');
        $paymentId = $request->query('payment_id');

        $result = $this->paymentService->verifyPayment('stripe', [
            'session_id' => $sessionId,
            'payment_id' => $paymentId,
        ]);

        if ($result['success']) {
            session()->forget('cart');
            return redirect()->route('payment.success', ['payment_id' => $paymentId]);
        }

        return redirect()->route('payment.failed', [
            'payment_id' => $paymentId,
            'reason' => $result['message'] ?? 'Stripe payment could not be verified.',
        ]);
    }

    /**
     * Verify Cashfree Payment Callback
     */
    public function verifyCashfree(Request $request)
    {
        $orderId = $request->query('order_id');
        $paymentId = $request->query('payment_id');

        $result = $this->paymentService->verifyPayment('cashfree', [
            'order_id' => $orderId,
            'payment_id' => $paymentId,
        ]);

        if ($result['success']) {
            session()->forget('cart');
            return redirect()->route('payment.success', ['payment_id' => $paymentId]);
        }

        return redirect()->route('payment.failed', [
            'payment_id' => $paymentId,
            'reason' => $result['message'] ?? 'Cashfree payment verification failed.',
        ]);
    }

    /**
     * Test / Simulation Action (for testing successful or failed payment)
     */
    public function testSimulate(Request $request)
    {
        $validated = $request->validate([
            'payment_id' => 'required|exists:payments,id',
            'action' => 'required|in:success,fail,cancel',
            'method' => 'nullable|string',
        ]);

        $payment = Payment::with('order')->findOrFail($validated['payment_id']);
        $gateway = PaymentGateway::where('provider', $payment->gateway)->first();

        if ($gateway && $gateway->mode !== 'test') {
            return response()->json(['success' => false, 'message' => 'Simulation only allowed in TEST MODE.'], 403);
        }

        if ($validated['action'] === 'success') {
            $payment->update([
                'status' => 'successful',
                'payment_method' => $validated['method'] ?? 'UPI (Simulated Test)',
                'paid_at' => now(),
                'gateway_response' => array_merge($payment->gateway_response ?? [], [
                    'simulated_test_mode' => true,
                    'verified_at' => now()->toISOString(),
                    'test_reference' => 'TEST_SIM_' . strtoupper(bin2hex(random_bytes(6))),
                ]),
            ]);

            if ($payment->order) {
                $payment->order->update([
                    'payment_status' => 'paid',
                    'payment_method' => strtoupper($payment->gateway) . ' (TEST MODE)',
                ]);
            }

            session()->forget('cart');

            return response()->json([
                'success' => true,
                'redirect_url' => route('payment.success', ['payment_id' => $payment->id]),
            ]);
        } elseif ($validated['action'] === 'fail') {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => array_merge($payment->gateway_response ?? [], [
                    'simulated_failure' => true,
                    'error' => 'Payment authorization declined by simulated bank.',
                ]),
            ]);

            if ($payment->order) {
                $payment->order->update(['payment_status' => 'failed']);
            }

            return response()->json([
                'success' => true,
                'redirect_url' => route('payment.failed', ['payment_id' => $payment->id, 'reason' => 'Simulated test bank decline']),
            ]);
        } else {
            $payment->update([
                'status' => 'failed',
                'gateway_response' => array_merge($payment->gateway_response ?? [], [
                    'simulated_cancelled' => true,
                    'error' => 'Payment cancelled by user.',
                ]),
            ]);

            return response()->json([
                'success' => true,
                'redirect_url' => route('payment.cancel', ['payment_id' => $payment->id]),
            ]);
        }
    }

    /**
     * Payment Success Page
     */
    public function success(Request $request)
    {
        $paymentId = $request->query('payment_id');
        $payment = Payment::with('order.items')->findOrFail($paymentId);
        return view('pages.payment-success', compact('payment'));
    }

    /**
     * Payment Failed Page
     */
    public function failed(Request $request)
    {
        $paymentId = $request->query('payment_id');
        $reason = $request->query('reason', 'The transaction could not be completed.');
        $payment = $paymentId ? Payment::with('order')->find($paymentId) : null;
        return view('pages.payment-failed', compact('payment', 'reason'));
    }

    /**
     * Payment Cancelled Page
     */
    public function cancel(Request $request)
    {
        $paymentId = $request->query('payment_id');
        $payment = $paymentId ? Payment::with('order')->find($paymentId) : null;
        return view('pages.payment-cancel', compact('payment'));
    }
}

