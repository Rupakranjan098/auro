<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PosTest extends TestCase
{
    use DatabaseTransactions;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    public function test_guest_cannot_access_pos_terminal(): void
    {
        $this->get('/admin/pos')->assertRedirect('/login');
    }

    public function test_admin_can_view_pos_terminal(): void
    {
        $admin = $this->createAdmin();

        $category = Category::create([
            'name' => 'POS Starters',
            'slug' => 'pos-starters-' . uniqid(),
            'is_active' => true,
            'sort_order' => 1,
        ]);

        MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Paneer Tikka POS',
            'slug' => 'paneer-tikka-pos-' . uniqid(),
            'price' => 320,
            'is_available' => true,
            'is_vegetarian' => true,
        ]);

        $this->actingAs($admin)
            ->get('/admin/pos')
            ->assertStatus(200)
            ->assertSee('POS Terminal')
            ->assertSee('Current Bill')
            ->assertSee('Paneer Tikka POS');
    }

    public function test_admin_can_create_dine_in_pos_order_and_view_receipt(): void
    {
        $admin = $this->createAdmin();

        $category = Category::create([
            'name' => 'POS Mains',
            'slug' => 'pos-mains-' . uniqid(),
            'is_active' => true,
            'sort_order' => 1,
        ]);

        $item = MenuItem::create([
            'category_id' => $category->id,
            'name' => 'Awadhi Dum Biryani POS',
            'slug' => 'awadhi-dum-biryani-pos-' . uniqid(),
            'price' => 500,
            'is_available' => true,
            'is_vegetarian' => false,
        ]);

        $table = RestaurantTable::create([
            'table_number' => '99',
            'seating_area' => 'Royal Lounge',
            'capacity' => 4,
            'status' => 'available',
            'is_active' => true,
            'qr_token' => 'test-token-99-' . uniqid(),
        ]);

        $response = $this->actingAs($admin)->postJson('/admin/pos/order', [
            'order_type' => 'dine-in',
            'restaurant_table_id' => $table->id,
            'customer_name' => 'Aarav',
            'payment_method' => 'upi',
            'discount_amount' => 50,
            'items' => [
                ['id' => $item->id, 'quantity' => 2],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $orderId = $response->json('order.id');
        $order = Order::findOrFail($orderId);

        // Subtotal = 1000, Discount = 50, Taxable = 950, GST 5% = 47.50, Total = 997.50
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'restaurant_table_id' => $table->id,
            'order_type' => 'dine-in',
            'subtotal' => 1000.00,
            'discount_amount' => 50.00,
            'tax_amount' => 47.50,
            'total_amount' => 997.50,
            'payment_status' => 'paid',
            'payment_method' => 'upi',
        ]);

        $this->assertDatabaseHas('restaurant_tables', [
            'id' => $table->id,
            'status' => 'occupied',
        ]);

        $this->actingAs($admin)
            ->get('/admin/pos/receipt/' . $order->id)
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Awadhi Dum Biryani POS');
    }
}
