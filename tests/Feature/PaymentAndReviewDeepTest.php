<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\PaymentWebhook;
use App\Models\QrCode;
use App\Models\Review;
use App\Services\PaymentGatewayService;
use App\Services\QrReviewService;
use Illuminate\Support\Facades\Crypt;

class PaymentAndReviewDeepTest extends TestCase
{
    protected function getAdmin()
    {
        return User::where('role', 'admin')->first();
    }

    public function test_admin_payment_gateway_update_and_encryption()
    {
        $admin = $this->getAdmin();
        $gateway = PaymentGateway::where('provider', 'razorpay')->first();

        $response = $this->actingAs($admin)->put("/admin/settings/payment-gateways/{$gateway->id}", [
            'name' => 'Razorpay Custom Secure',
            'key_id' => 'rzp_test_NEW_KEY_123',
            'secret_key' => 'new_super_secret_test_key_999',
            'webhook_secret' => 'whsec_new_super_secret',
            'mode' => 'test',
            'is_active' => '1',
        ]);

        $response->assertRedirect();

        $gateway->refresh();
        $this->assertEquals('Razorpay Custom Secure', $gateway->name);
        $this->assertEquals('rzp_test_NEW_KEY_123', $gateway->key_id);
        $this->assertEquals('new_super_secret_test_key_999', $gateway->getSecretKey());
        $this->assertEquals('whsec_new_super_secret', $gateway->getWebhookSecret());
        $this->assertTrue($gateway->is_active);
    }

    public function test_set_default_payment_gateway()
    {
        $admin = $this->getAdmin();
        $stripe = PaymentGateway::where('provider', 'stripe')->first();

        $response = $this->actingAs($admin)->post("/admin/settings/payment-gateways/{$stripe->id}/default");
        $response->assertRedirect();

        $stripe->refresh();
        $this->assertTrue($stripe->is_default);

        $rzp = PaymentGateway::where('provider', 'razorpay')->first();
        $this->assertFalse($rzp->is_default);

        // Reset razorpay as default
        $this->actingAs($admin)->post("/admin/settings/payment-gateways/{$rzp->id}/default");
    }

    public function test_test_connection_endpoint()
    {
        $admin = $this->getAdmin();
        $gateway = PaymentGateway::where('provider', 'razorpay')->first();

        $response = $this->actingAs($admin)->postJson("/admin/settings/payment-gateways/{$gateway->id}/test-connection", [
            'secret_key' => 'test_dummy_secret',
        ]);

        $response->assertStatus(200);
        $this->assertArrayHasKey('success', $response->json());
        $this->assertArrayHasKey('message', $response->json());
    }

    public function test_ai_suggestions_hindi_and_hinglish()
    {
        $service = app(QrReviewService::class);

        // Hindi 5-star
        $hindi5 = $service->generateReviewSuggestions(5, ['Food Quality', 'Restaurant Ambience'], 'hi');
        $this->assertIsArray($hindi5);
        $this->assertNotEmpty($hindi5[0]);

        // Hinglish 5-star
        $hinglish5 = $service->generateReviewSuggestions(5, ['Taste & Flavour', 'Service Quality'], 'hinglish');
        $this->assertIsArray($hinglish5);
        $this->assertStringContainsString('AURA', $hinglish5[0]);

        // English 3-star honest
        $en3 = $service->generateReviewSuggestions(3, ['Overall Experience'], 'en');
        $this->assertIsArray($en3);
    }

    public function test_qr_scan_and_review_submission_tracking()
    {
        $qr = QrCode::firstOrCreate(
            ['code' => 'TEST-T99'],
            [
                'title' => 'Table 99 Test Standee',
                'type' => 'table',
                'target_url' => url('/review/TEST-T99'),
                'is_active' => true,
            ]
        );

        $initialScans = $qr->scan_count;

        // Scan review landing page
        $res = $this->get("/review/{$qr->code}");
        $res->assertStatus(200);

        $qr->refresh();
        $this->assertEquals($initialScans + 1, $qr->scan_count);

        // Submit review
        $reviewRes = $this->postJson('/api/review/submit', [
            'qr_code_id' => $qr->id,
            'customer_name' => 'Royal Maharani',
            'customer_phone' => '9812345678',
            'rating' => 5,
            'topics' => ['Restaurant Ambience', 'Food Quality'],
            'final_review' => 'Outstanding emerald decor and delicious kebabs!',
            'language' => 'en',
        ]);

        $reviewRes->assertStatus(200);
        $reviewRes->assertJson(['success' => true]);

        $qr->refresh();
        $this->assertGreaterThan(0, $qr->review_count);
    }

    public function test_webhook_idempotency()
    {
        $gateway = PaymentGateway::where('provider', 'razorpay')->first();
        $webhookSecret = $gateway->getWebhookSecret();

        $eventId = 'evt_test_unique_' . time();
        $payload = [
            'event_id' => $eventId,
            'event' => 'payment.captured',
            'amount' => 50000,
        ];
        $jsonPayload = json_encode($payload);
        $signature = hash_hmac('sha256', $jsonPayload, $webhookSecret ?: '');

        // 1st request with valid cryptographic signature header
        $res1 = $this->call(
            'POST',
            '/payment/webhook/razorpay',
            [],
            [],
            [],
            [
                'HTTP_X-Razorpay-Signature' => $signature,
                'CONTENT_TYPE' => 'application/json',
            ],
            $jsonPayload
        );
        $res1->assertStatus(200);

        // 2nd request with same event_id
        $res2 = $this->call(
            'POST',
            '/payment/webhook/razorpay',
            [],
            [],
            [],
            [
                'HTTP_X-Razorpay-Signature' => $signature,
                'CONTENT_TYPE' => 'application/json',
            ],
            $jsonPayload
        );
        $res2->assertStatus(200);
        $res2->assertJson(['status' => 'already_processed']);
    }
}
