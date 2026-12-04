<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use App\Models\QrCode;
use App\Services\PaymentGatewayService;
use App\Services\QrReviewService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RestaurantPlatformTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;
    public function test_homepage_loads_successfully()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('AURA');
    }

    public function test_menu_page_loads_with_dishes()
    {
        $response = $this->get('/menu');
        $response->assertStatus(200);
        $response->assertSee('Our Culinary Menu');
    }

    public function test_table_booking_submission()
    {
        $response = $this->postJson('/book-table', [
            'customer_name' => 'Royal Guest',
            'customer_email' => 'guest@aurarestaurant.com',
            'customer_phone' => '+919876543210',
            'guest_count' => 4,
            'reservation_date' => date('Y-m-d', strtotime('+1 day')),
            'reservation_time' => '19:30',
            'table_preference' => 'Emerald Velvet Booth',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $this->assertDatabaseHas('reservations', ['customer_name' => 'Royal Guest']);
    }

    public function test_ai_review_suggestions_api()
    {
        $response = $this->postJson('/api/review/suggest', [
            'rating' => 5,
            'topics' => ['Food Quality', 'Restaurant Ambience'],
            'language' => 'en',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);
        $suggestions = $response->json('suggestions');
        $this->assertIsArray($suggestions);
        $this->assertCount(3, $suggestions);
    }

    public function test_qr_svg_generation()
    {
        $response = $this->get('/qr/svg/AURA-GEN-REVIEW');
        $response->assertStatus(200);
        $this->assertStringContainsString('image/svg+xml', $response->headers->get('Content-Type'));
    }

    public function test_sitemap_xml()
    {
        $response = $this->get('/sitemap.xml');
        $response->assertStatus(200);
        $this->assertStringContainsString('application/xml', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('<urlset', $response->getContent());
    }

    public function test_payment_gateway_encryption_and_retrieval()
    {
        $gateway = PaymentGateway::where('provider', 'razorpay')->first();
        $this->assertNotNull($gateway);
        $this->assertNotEmpty($gateway->getSecretKey());
        $this->assertFalse(str_contains(json_encode($gateway->toArray()), $gateway->getSecretKey()), 'Secret key must never be exposed in array serialization.');
    }

    public function test_payment_simulation_flow()
    {
        $order = Order::firstOrCreate(
            ['order_number' => 'TEST-ORD-999'],
            [
                'customer_name' => 'Test Diner',
                'customer_phone' => '9876543210',
                'order_type' => 'dine-in',
                'subtotal' => 500,
                'tax_amount' => 25,
                'total_amount' => 525,
                'payment_status' => 'pending',
                'payment_method' => 'razorpay',
            ]
        );

        $payment = Payment::create([
            'order_id' => $order->id,
            'transaction_id' => 'TXN_TEST_' . time(),
            'gateway' => 'razorpay',
            'amount' => 525,
            'currency' => 'INR',
            'status' => 'pending',
        ]);

        $response = $this->postJson('/payment/test-simulate', [
            'payment_id' => $payment->id,
            'action' => 'success',
            'method' => 'Test Simulation UPI',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $payment->refresh();
        $this->assertEquals('successful', $payment->status);
        $this->assertEquals('paid', $payment->order->payment_status);
    }

    public function test_admin_portal_protection()
    {
        // Unauthenticated access should redirect to login
        $response = $this->get('/admin/dashboard');
        $response->assertRedirect();

        // Authenticated admin access
        $admin = User::where('role', 'admin')->first();
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Culinary Command Center');
    }

    protected function tearDown(): void
    {
        Order::where('order_number', 'like', '%TEST%')->delete();
        Payment::where('transaction_id', 'like', '%TXN_TEST%')->delete();
        \App\Models\Reservation::where('customer_name', 'Royal Guest')->delete();
        \App\Models\Review::where('customer_name', 'like', '%test%')->orWhere('final_review', 'like', '%test%')->delete();
        \App\Models\AdminAuditLog::where('user_name', 'like', '%test%')->delete();
        parent::tearDown();
    }
}
