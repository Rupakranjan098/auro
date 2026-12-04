<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RestaurantTable;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Support\Str;

class RestaurantTableSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Seed Restaurant Tables (10 distinctive luxury tables)
        $tables = [
            ['table_number' => '01', 'name' => 'Royal Emerald Booth', 'capacity' => 4, 'seating_area' => 'Main Dining Hall'],
            ['table_number' => '02', 'name' => 'Velvet Couple Alcove', 'capacity' => 2, 'seating_area' => 'Emerald Lounge'],
            ['table_number' => '03', 'name' => 'Imperial Window Vista', 'capacity' => 4, 'seating_area' => 'Window Lounge'],
            ['table_number' => '04', 'name' => 'Maharaja Family Suite', 'capacity' => 6, 'seating_area' => 'VIP Dining Hall'],
            ['table_number' => '05', 'name' => 'Central Chandelier Table', 'capacity' => 4, 'seating_area' => 'Main Dining Hall'],
            ['table_number' => '06', 'name' => 'Ambassador Royal Table', 'capacity' => 8, 'seating_area' => 'VIP Dining Hall'],
            ['table_number' => '07', 'name' => 'Terrace Starlight 01', 'capacity' => 4, 'seating_area' => 'Outdoor Terrace'],
            ['table_number' => '08', 'name' => 'Terrace Starlight 02', 'capacity' => 4, 'seating_area' => 'Outdoor Terrace'],
            ['table_number' => '09', 'name' => 'Fountain Courtyard Booth', 'capacity' => 4, 'seating_area' => 'Courtyard Lounge'],
            ['table_number' => '10', 'name' => 'The Gold Crest Suite', 'capacity' => 6, 'seating_area' => 'Private Dining'],
        ];

        foreach ($tables as $t) {
            $table = RestaurantTable::firstOrCreate(
                ['table_number' => $t['table_number']],
                [
                    'name' => $t['name'],
                    'capacity' => $t['capacity'],
                    'seating_area' => $t['seating_area'],
                    'status' => 'available',
                    'is_active' => true,
                    'qr_token' => 'tbl_' . Str::lower(Str::random(12)),
                ]
            );
            $table->ensureQrCode();
        }

        // 2. Ensure Chinese Category & Items exist
        $chineseCat = Category::firstOrCreate(
            ['slug' => 'chinese-wok-specialities'],
            [
                'name' => 'Chinese & Indo-Chinese',
                'description' => 'Sizzling woks, hand-rolled dim sums, and spicy Schezwan specialties',
                'icon' => 'fa-bowl-rice',
                'sort_order' => 5,
                'is_active' => true,
            ]
        );

        $chineseDishes = [
            [
                'name' => 'Crispy Chilli Paneer Dry',
                'description' => 'Wok-tossed cottage cheese cubes with bell peppers, spring onions, and dark roasted soya glaze.',
                'price' => 340.00,
                'discounted_price' => 299.00,
                'dietary_type' => 'veg',
                'is_spicy' => true,
                'is_chef_special' => true,
                'image' => 'images/aura/food_starter.jpg',
            ],
            [
                'name' => 'Schezwan Chilli Garlic Murgh',
                'description' => 'Crispy chicken morsels tossed in house-made Sichuan pepper chili oil and scallions.',
                'price' => 420.00,
                'discounted_price' => null,
                'dietary_type' => 'non-veg',
                'is_spicy' => true,
                'is_chef_special' => false,
                'image' => 'images/aura/food_starter.jpg',
            ],
            [
                'name' => 'Veg Wok-Tossed Hakka Noodles',
                'description' => 'Silky noodles tossed on high flames with shredded julienne vegetables and light aromatic herbs.',
                'price' => 280.00,
                'discounted_price' => null,
                'dietary_type' => 'veg',
                'is_spicy' => false,
                'is_chef_special' => false,
                'image' => 'images/aura/food_main.jpg',
            ],
            [
                'name' => 'Crispy Vegetable Spring Rolls',
                'description' => 'Golden flaky pastry rolls packed with glass noodles and crunchy veggies, served with sweet plum sauce.',
                'price' => 260.00,
                'discounted_price' => 220.00,
                'dietary_type' => 'veg',
                'is_spicy' => false,
                'is_chef_special' => false,
                'image' => 'images/aura/food_starter.jpg',
            ],
            [
                'name' => 'Burnt Garlic Chicken Fried Rice',
                'description' => 'Aromatic basmati tossed with golden fried garlic chips, diced chicken, and wok greens.',
                'price' => 360.00,
                'discounted_price' => null,
                'dietary_type' => 'non-veg',
                'is_spicy' => false,
                'is_chef_special' => true,
                'image' => 'images/aura/food_biryani.jpg',
            ],
        ];

        foreach ($chineseDishes as $dish) {
            MenuItem::firstOrCreate(
                ['slug' => Str::slug($dish['name'])],
                array_merge($dish, [
                    'category_id' => $chineseCat->id,
                    'is_available' => true,
                ])
            );
        }
    }
}

