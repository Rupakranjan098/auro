<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TableQrOrderingSystemTest extends TestCase
{
    use \Illuminate\Foundation\Testing\DatabaseTransactions;

    protected User $admin;
    protected RestaurantTable $table;
    protected MenuItem $dish1;
    protected MenuItem $dish2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::firstOrCreate(
            ['email' => 'admin_test@aurarestaurant.com'],
            [
                'name' => 'Admin Tester',
                'role' => 'admin',
                'password' => bcrypt('secret123'),
            ]
        );

        $category = Category::firstOrCreate(
            ['slug' => 'test-signature-category'],
            ['name' => 'Signature Curries', 'is_active' => true]
        );

        $this->dish1 = MenuItem::firstOrCreate(
            ['slug' => 'test-murgh-makhani'],
            [
                'category_id' => $category->id,
                'name' => 'Test Murgh Makhani',
                'price' => 450.00,
                'discounted_price' => 399.00,
                'dietary_type' => 'non-veg',
                'is_available' => true,
            ]
        );

        $this->dish2 = MenuItem::firstOrCreate(
            ['slug' => 'test-paneer-tikka'],
            [
                'category_id' => $category->id,
                'name' => 'Test Paneer Tikka',
                'price' => 320.00,
                'discounted_price' => null,
                'dietary_type' => 'veg',
                'is_available' => true,
            ]
        );

        $this->table = RestaurantTable::firstOrCreate(
            ['table_number' => '99'],
            [
                'name' => 'VIP Corner Test',
                'capacity' => 4,
                'seating_area' => 'Private Dining',
                'status' => 'available',
                'is_active' => true,
                'qr_token' => 'tbl_test_token_99',
            ]
        );
        $this->table->ensureQrCode();
    }

    public function test_customer_can_open_digital_menu_with_secure_table_token()
    {
        $response = $this->get('/menu/' . $this->table->qr_token);

        $response->assertStatus(200);
        $response->assertSee('You are ordering from Table 99');
        $response->assertSessionHas('dining_table_number', '99');
        $response->assertSessionHas('dining_table_token', 'tbl_test_token_99');
    }

    public function test_customer_can_place_table_order_with_server_side_pricing()
    {
        $payload = [
            'table_token' => $this->table->qr_token,
            'items' => [
                [
                    'id' => $this->dish1->id,
                    'quantity' => 2,
                    'instructions' => 'Extra butter gravy',
                ],
                [
                    'id' => $this->dish2->id,
                    'quantity' => 1,
                    'instructions' => 'Crispy roasted',
                ],
            ],
            'customer_name' => 'Aditi Sharma',
            'customer_phone' => '9876543210',
            'special_instructions' => 'Bring starters first please',
        ];

        $response = $this->postJson(route('order.place-table-order'), $payload);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        // Verify prices were calculated using backend DB effective prices:
        // dish1 discounted_price = 399 * 2 = 798
        // dish2 price = 320 * 1 = 320
        // subtotal = 1118
        // tax = 1118 * 0.05 = 55.90
        // total = 1173.90
        $this->assertDatabaseHas('orders', [
            'restaurant_table_id' => $this->table->id,
            'table_number' => '99',
            'customer_name' => 'Aditi Sharma',
            'subtotal' => 1118.00,
            'total_amount' => 1173.90,
            'order_status' => 'pending',
            'order_type' => 'dine-in',
        ]);

        // Table status should be updated to occupied
        $this->assertEquals('occupied', $this->table->fresh()->status);
    }

    public function test_table_can_place_multiple_separate_orders_without_overwriting()
    {
        // First Order (Starters)
        $this->postJson(route('order.place-table-order'), [
            'table_token' => $this->table->qr_token,
            'items' => [['id' => $this->dish2->id, 'quantity' => 1]],
            'customer_name' => 'First Round',
        ]);

        // Second Order (Main Course)
        $this->postJson(route('order.place-table-order'), [
            'table_token' => $this->table->qr_token,
            'items' => [['id' => $this->dish1->id, 'quantity' => 1]],
            'customer_name' => 'Second Round',
        ]);

        $ordersCount = Order::where('restaurant_table_id', $this->table->id)->count();
        $this->assertGreaterThanOrEqual(2, $ordersCount);
    }

    public function test_admin_can_view_table_orders_dashboard_and_live_polling()
    {
        $response = $this->actingAs($this->admin)->get(route('admin.orders.table-orders'));
        $response->assertStatus(200);
        $response->assertSee('Table Orders & Live Kitchen');

        // Live polling endpoint
        $liveResponse = $this->actingAs($this->admin)->getJson(route('admin.orders.live'));
        $liveResponse->assertStatus(200);
        $liveResponse->assertJsonStructure(['has_new', 'latest_id', 'pending_count']);
    }

    public function test_admin_can_update_order_status_workflow()
    {
        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'restaurant_table_id' => $this->table->id,
            'table_number' => $this->table->table_number,
            'customer_name' => 'Workflow Guest',
            'customer_phone' => '9999999999',
            'order_type' => 'dine-in',
            'subtotal' => 500,
            'total_amount' => 525,
            'order_status' => 'pending',
        ]);

        // 1. Pending -> Accepted
        $this->actingAs($this->admin)->postJson(route('admin.orders.update-status', $order->id), [
            'order_status' => 'accepted',
        ])->assertJson(['success' => true, 'status' => 'accepted']);

        // 2. Accepted -> Preparing
        $this->actingAs($this->admin)->postJson(route('admin.orders.update-status', $order->id), [
            'order_status' => 'preparing',
        ])->assertJson(['success' => true, 'status' => 'preparing']);

        // 3. Preparing -> Ready
        $this->actingAs($this->admin)->postJson(route('admin.orders.update-status', $order->id), [
            'order_status' => 'ready',
        ])->assertJson(['success' => true, 'status' => 'ready']);

        // 4. Ready -> Served
        $this->actingAs($this->admin)->postJson(route('admin.orders.update-status', $order->id), [
            'order_status' => 'served',
        ])->assertJson(['success' => true, 'status' => 'served']);

        // 5. Served -> Completed
        $this->actingAs($this->admin)->postJson(route('admin.orders.update-status', $order->id), [
            'order_status' => 'completed',
        ])->assertJson(['success' => true, 'status' => 'completed']);
    }

    public function test_admin_can_manage_tables_and_download_qr_png()
    {
        // 1. View tables dashboard
        $response = $this->actingAs($this->admin)->get(route('admin.tables.index'));
        $response->assertStatus(200);
        $response->assertSee('Table QR Codes & Tables');

        // 2. Create new table
        $newTableNumber = '88';
        RestaurantTable::where('table_number', $newTableNumber)->delete();

        $createResponse = $this->actingAs($this->admin)->post(route('admin.tables.store'), [
            'table_number' => $newTableNumber,
            'name' => 'Royal Terrace',
            'capacity' => 4,
            'seating_area' => 'Terrace Lounge',
        ]);
        $createResponse->assertSessionHas('success');
        $this->assertDatabaseHas('restaurant_tables', ['table_number' => $newTableNumber]);

        $createdTable = RestaurantTable::where('table_number', $newTableNumber)->first();

        // 3. Download PNG with logo
        $pngResponse = $this->actingAs($this->admin)->get(route('admin.tables.download-png', $createdTable->id));
        $pngResponse->assertStatus(200);
        $pngResponse->assertHeader('Content-Type', 'image/png');

        // 4. Standee view
        $standeeResponse = $this->actingAs($this->admin)->get(route('admin.tables.standee', $createdTable->id));
        $standeeResponse->assertStatus(200);
        $standeeResponse->assertSee("TABLE {$newTableNumber}");

        // 5. Combined bill endpoint
        $billResponse = $this->actingAs($this->admin)->getJson(route('admin.tables.bill', $this->table->id));
        $billResponse->assertStatus(200);
        $billResponse->assertJsonStructure(['table_number', 'grand_total', 'orders']);
    }

    public function test_single_qr_code_serves_both_menu_ordering_and_ai_reviews()
    {
        // 1. Customer scans table QR -> lands on /menu/{token}
        $menuResponse = $this->get('/menu/' . $this->table->qr_token);
        $menuResponse->assertStatus(200);
        $menuResponse->assertSee("Table {$this->table->table_number}");
        // Both ordering and AI Reviews accessible on this page
        $menuResponse->assertSee('AI Review');
        $menuResponse->assertSee('ai-review-modal');

        // 2. Customer accesses review with the exact same table QR token
        $reviewResponse = $this->get('/review/' . $this->table->qr_token);
        $reviewResponse->assertStatus(200);
        $reviewResponse->assertSee("Table {$this->table->table_number}");
        $reviewResponse->assertSee('Switch to Digital Menu');

        // 3. Standee tent card displays unified copy & print color preservation rules
        $standeeResponse = $this->actingAs($this->admin)->get(route('admin.tables.standee', $this->table->id));
        $standeeResponse->assertStatus(200);
        $standeeResponse->assertSee('SCAN TO ORDER', false);
        $standeeResponse->assertSee('-webkit-print-color-adjust: exact', false);
        $standeeResponse->assertSee('#041411');
        $standeeResponse->assertSee('#d4af37');
    }
}

