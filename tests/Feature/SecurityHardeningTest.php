<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\PaymentGateway;
use Illuminate\Foundation\Testing\DatabaseTransactions;

class SecurityHardeningTest extends TestCase
{
    use DatabaseTransactions;

    public function test_security_headers_are_attached_to_all_responses()
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-XSS-Protection', '1; mode=block');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertNotEmpty($response->headers->get('Content-Security-Policy'));
    }

    public function test_input_sanitization_middleware_strips_malicious_tags()
    {
        $table = RestaurantTable::first();

        $response = $this->postJson('/order/place-table-order', [
            'table_token' => $table->qr_token,
            'customer_name' => 'John <script>alert("XSS")</script>Doe',
            'special_instructions' => 'Extra spicy <img src="x" onerror="steal()"/> please',
            'items' => [
                [
                    'id' => MenuItem::where('is_available', true)->first()->id,
                    'quantity' => 1,
                    'instructions' => '<b onmouseover="evil()">No onions</b>',
                ]
            ],
        ]);

        $response->assertStatus(200);
        $order = \App\Models\Order::latest()->first();

        // Ensure tags were stripped cleanly
        $this->assertStringNotContainsString('<script>', $order->customer_name);
        $this->assertStringNotContainsString('<img', (string)$order->notes);
    }

    public function test_admin_routes_are_strictly_protected_by_auth_middleware()
    {
        $protectedUrls = [
            '/admin/dashboard',
            '/admin/menu',
            '/admin/orders',
            '/admin/table-orders',
            '/admin/tables',
            '/admin/settings/payment-gateways',
            '/admin/settings/audit-logs',
        ];

        foreach ($protectedUrls as $url) {
            $response = $this->get($url);
            $response->assertRedirect('/login');
        }
    }

    public function test_webhook_rejects_invalid_signature()
    {
        PaymentGateway::updateOrCreate(
            ['provider' => 'razorpay'],
            [
                'name' => 'Razorpay Test',
                'is_active' => true,
                'operating_mode' => 'test',
                'webhook_secret' => 'super_secret_webhook_key_123',
            ]
        );

        $response = $this->call(
            'POST',
            '/payment/webhook/razorpay',
            [],
            [],
            [],
            [
                'HTTP_X-Razorpay-Signature' => 'bogus_tampered_signature',
                'CONTENT_TYPE' => 'application/json',
            ],
            json_encode(['event' => 'payment.captured'])
        );

        $response->assertStatus(400);
        $response->assertJson(['error' => 'Invalid webhook signature.']);
    }

    public function test_custom_404_error_view_renders_cleanly()
    {
        $response = $this->get('/non-existent-culinary-route-999');
        $response->assertStatus(404);
        $response->assertSee('404 – Gastronomy Not Found');
    }

    protected function tearDown(): void
    {
        \App\Models\Order::where('customer_name', 'like', '%John%')->delete();
        \App\Models\AdminAuditLog::where('user_name', 'like', '%test%')->delete();
        parent::tearDown();
    }
}
