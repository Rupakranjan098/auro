<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\RestaurantTable;
use App\Models\User;

class MobileResponsivenessTest extends TestCase
{
    public function test_customer_layout_contains_mobile_viewport_and_ios_meta_tags()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('viewport-fit=cover', false);
        $response->assertSee('apple-mobile-web-app-capable', false);
        $response->assertSee('theme-color', false);
        $response->assertSee('font-size: 16px !important', false);
        $response->assertSee('-webkit-tap-highlight-color: transparent', false);
        $response->assertSee('env(safe-area-inset-bottom', false);
    }

    public function test_admin_layout_contains_mobile_viewport_and_drawer()
    {
        $admin = User::where('role', 'admin')->first() ?? User::first();

        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('viewport-fit=cover', false);
        $response->assertSee('admin-mobile-drawer', false);
        $response->assertSee('toggleAdminMobileMenu', false);
    }

    public function test_menu_renders_with_mobile_steppers_and_floating_cart_drawer()
    {
        $table = RestaurantTable::first();
        $token = $table ? $table->qr_token : '';

        $response = $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_4 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Mobile/15E148 Safari/604.1',
        ])->get('/menu/' . $token);

        $response->assertStatus(200);
        $response->assertSee('live-cart-bar', false);
        $response->assertSee('table-order-modal', false);
        $response->assertSee('floating-ai-review-btn', false);
        $response->assertSee('env(safe-area-inset-bottom', false);
    }

    public function test_menu_renders_with_android_user_agent()
    {
        $table = RestaurantTable::first();
        $token = $table ? $table->qr_token : '';

        $response = $this->withHeaders([
            'User-Agent' => 'Mozilla/5.0 (Linux; Android 14; SM-S918B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/122.0.6261.119 Mobile Safari/537.36',
        ])->get('/menu/' . $token);

        $response->assertStatus(200);
        $response->assertSee('live-cart-bar', false);
        $response->assertSee('Add To Order', false);
    }
}
