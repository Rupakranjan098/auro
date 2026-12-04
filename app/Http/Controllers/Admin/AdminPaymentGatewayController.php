<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentGateway;
use App\Models\AdminAuditLog;
use App\Services\PaymentGatewayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPaymentGatewayController extends Controller
{
    protected PaymentGatewayService $paymentService;

    public function __construct(PaymentGatewayService $paymentService)
    {
        $this->paymentService = $paymentService;
    }

    /**
     * Settings -> Payment Gateway Configuration Page
     */
    public function index()
    {
        // Ensure default records exist for razorpay, stripe, and cashfree
        $providers = [
            'razorpay' => 'Razorpay (Cards, UPI, Netbanking)',
            'stripe' => 'Stripe (International Cards & Wallets)',
            'cashfree' => 'Cashfree (UPI, Cards & Netbanking)',
        ];

        foreach ($providers as $provider => $name) {
            PaymentGateway::firstOrCreate(
                ['provider' => $provider],
                [
                    'name' => $name,
                    'mode' => 'test',
                    'is_active' => ($provider === 'razorpay'),
                    'is_default' => ($provider === 'razorpay'),
                ]
            );
        }

        $gateways = PaymentGateway::all();

        return view('admin.settings.payment-gateways', compact('gateways'));
    }

    /**
     * Save / Update Gateway Configuration
     */
    public function update(Request $request, int $id)
    {
        $gateway = PaymentGateway::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'key_id' => 'nullable|string|max:255',
            'secret_key' => 'nullable|string|max:500',
            'webhook_secret' => 'nullable|string|max:500',
            'mode' => 'required|in:test,live',
            'is_active' => 'nullable|boolean',
        ]);

        $is_active = $request->boolean('is_active');

        $gateway->name = $validated['name'];
        $gateway->key_id = $validated['key_id'];
        $gateway->mode = $validated['mode'];
        $gateway->is_active = $is_active;

        // Only update secret key if non-empty submitted
        if (!empty($validated['secret_key'])) {
            $gateway->secret_key = $validated['secret_key'];
        }

        // Only update webhook secret if non-empty submitted
        if (!empty($validated['webhook_secret'])) {
            $gateway->webhook_secret = $validated['webhook_secret'];
        }

        $gateway->save();

        AdminAuditLog::record('updated_payment_gateway', 'payments', [
            'gateway' => $gateway->provider,
            'mode' => $gateway->mode,
            'is_active' => $gateway->is_active,
            'has_key_id' => !empty($gateway->key_id),
            'has_secret' => !empty($gateway->encrypted_secret_key),
        ]);

        return redirect()->back()->with('success', "{$gateway->name} configuration saved successfully.");
    }

    /**
     * Set Default Gateway
     */
    public function setDefault(int $id)
    {
        $gateway = PaymentGateway::findOrFail($id);

        DB::transaction(function () use ($gateway) {
            PaymentGateway::query()->update(['is_default' => false]);
            $gateway->update(['is_default' => true, 'is_active' => true]);
        });

        AdminAuditLog::record('set_default_payment_gateway', 'payments', ['gateway' => $gateway->provider]);

        return redirect()->back()->with('success', "{$gateway->name} is now the default payment gateway.");
    }

    /**
     * Test Gateway API Connection
     */
    public function testConnection(Request $request, int $id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        $inputSecret = $request->input('secret_key');

        $result = $this->paymentService->testConnection($gateway, $inputSecret);

        return response()->json($result);
    }

    /**
     * Reset Gateway Credentials
     */
    public function reset(int $id)
    {
        $gateway = PaymentGateway::findOrFail($id);
        $gateway->update([
            'key_id' => null,
            'encrypted_secret_key' => null,
            'encrypted_webhook_secret' => null,
            'mode' => 'test',
            'is_active' => false,
        ]);

        AdminAuditLog::record('reset_payment_gateway', 'payments', ['gateway' => $gateway->provider]);

        return redirect()->back()->with('success', "{$gateway->name} configuration has been reset.");
    }
}

