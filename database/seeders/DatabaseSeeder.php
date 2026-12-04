<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Setting;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\PaymentGateway;
use App\Models\QrCode;
use App\Models\Review;
use App\Models\Reservation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@aurarestaurant.com'],
            [
                'name' => 'Aura General Manager',
                'role' => 'admin',
                'phone' => '+91 98765 43210',
                'password' => Hash::make('admin123'),
            ]
        );

        // 2. Settings
        $defaultSettings = [
            'restaurant_name' => 'AURA Restaurant',
            'restaurant_tagline' => 'Opulent Dining & Handcrafted Culinary Artistry',
            'restaurant_phone' => '+91 98765 43210',
            'restaurant_whatsapp' => '919876543210',
            'restaurant_email' => 'reservations@aurarestaurant.com',
            'restaurant_address' => 'Plot 42, Emerald Promenade, Central Boulevard',
            'opening_hours' => 'Mon – Sun: 11:30 AM – 11:30 PM',
            'google_review_url' => 'https://search.google.com/local/writereview?placeid=ChIJ-AURA-RESTAURANT',
            'google_analytics_id' => 'G-AURA2026DEV',
            'google_search_console' => 'gsc-aura-verify-code-token',
            'seo_meta_title' => 'AURA Restaurant – Luxury Fine Dining & Gourmet Cuisine',
            'seo_meta_description' => 'Experience unforgettable culinary excellence in our plush emerald velvet ambience. Serving artisanal Indian gourmet, sizzling grills, fragrant biryanis, and handcrafted cocktails.',
            'seo_keywords' => 'Aura Restaurant, fine dining, luxury restaurant, best food in town, romantic dinner, family dining, tandoori grill, gourmet indian',
            'currency_symbol' => '₹',
            'currency_code' => 'INR',
            'tax_rate_percentage' => '5',
        ];

        foreach ($defaultSettings as $key => $value) {
            Setting::set($key, $value);
        }

        // 3. Payment Gateways
        $rzp = PaymentGateway::firstOrCreate(
            ['provider' => 'razorpay'],
            [
                'name' => 'Razorpay (Cards, UPI, NetBanking, Wallets)',
                'key_id' => 'rzp_test_AURA99DEMOKEY',
                'mode' => 'test',
                'is_active' => true,
                'is_default' => true,
            ]
        );
        $rzp->secret_key = 'sec_test_aura_demo_secret_2026';
        $rzp->webhook_secret = 'whsec_aura_test_webhook_2026';
        $rzp->save();

        $stripe = PaymentGateway::firstOrCreate(
            ['provider' => 'stripe'],
            [
                'name' => 'Stripe (International Cards & Wallets)',
                'key_id' => 'pk_test_AURA99STRIPEDEMOKEY',
                'mode' => 'test',
                'is_active' => false,
                'is_default' => false,
            ]
        );
        $stripe->secret_key = 'sk_test_aura_demo_stripe_secret';
        $stripe->save();

        $cf = PaymentGateway::firstOrCreate(
            ['provider' => 'cashfree'],
            [
                'name' => 'Cashfree (UPI, Cards & NetBanking)',
                'key_id' => 'CF_APP_ID_AURA99TEST',
                'mode' => 'test',
                'is_active' => false,
                'is_default' => false,
            ]
        );
        $cf->secret_key = 'cf_secret_aura_demo_key';
        $cf->save();

        // 4. Categories & Menu Items
        $categoriesData = [
            [
                'name' => 'Starters & Small Plates',
                'slug' => 'starters',
                'description' => 'Crisp, fiery and delicate bites prepared fresh to awaken your palate.',
                'sort_order' => 1,
                'items' => [
                    [
                        'name' => 'Truffle Malai Paneer Tikka',
                        'description' => 'Cottage cheese marinated in rich hung curd, white pepper, royal cream, and infused with Italian black truffle oil.',
                        'price' => 380,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/truffle-malai-paneer-tikka.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Galouti Kebab on Ulte Tawe Ka Paratha',
                        'description' => 'Melt-in-mouth smoked lamb patties infused with 24 Awadhi aromatic spices, served on miniature saffron parathas.',
                        'price' => 495,
                        'dietary_type' => 'non-veg',
                        'image' => 'images/dishes/galouti-kebab.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Crispy Lotus Stem in Sweet Chilli Plum',
                        'description' => 'Wok-tossed crunchy lotus stem tossed in a vibrant sweet plum and scallion glaze.',
                        'price' => 340,
                        'dietary_type' => 'vegan',
                        'image' => 'images/dishes/crispy-lotus-stem.jpg',
                        'is_chef_special' => false,
                        'is_spicy' => true,
                    ],
                    [
                        'name' => 'Bhatti Da Murgh Tikka',
                        'description' => 'Tender chicken morsels steeped in crushed coriander, dried pomegranate, and charcoal roasted.',
                        'price' => 440,
                        'dietary_type' => 'non-veg',
                        'image' => 'images/dishes/bhatti-da-murgh-tikka.jpg',
                        'is_chef_special' => false,
                        'is_spicy' => true,
                    ],
                ]
            ],
            [
                'name' => 'Clay Oven & Tandoor Grills',
                'slug' => 'tandoor-grills',
                'description' => 'Signature char-grilled creations roasted in traditional earthen ovens.',
                'sort_order' => 2,
                'items' => [
                    [
                        'name' => 'Aura Royal Tandoori Platter',
                        'description' => 'Chef’s assortment of Zafrani Murgh, Lamb Seekh, Amritsari Fish Tikka, and Paneer Angara with mint dip.',
                        'price' => 890,
                        'discounted_price' => 790,
                        'dietary_type' => 'non-veg',
                        'image' => 'images/dishes/aura-royal-tandoori-platter.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => true,
                    ],
                    [
                        'name' => 'Tandoori Smoked Stuffed Mushrooms',
                        'description' => 'Button mushrooms filled with herb cheddar, bell peppers, and coated with spiced tandoori marinade.',
                        'price' => 360,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/tandoori-stuffed-mushrooms.jpg',
                        'is_chef_special' => false,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Kasundi Mustard Charred Prawns',
                        'description' => 'Jumbo bay prawns marinated in artisanal Bengali Kasundi mustard and yellow chilli.',
                        'price' => 620,
                        'dietary_type' => 'non-veg',
                        'image' => 'images/dishes/kasundi-charred-prawns.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => true,
                    ],
                ]
            ],
            [
                'name' => 'Chef’s Signature Curries',
                'slug' => 'curries',
                'description' => 'Simmered slow in copper degs to extract deep velvety textures and royal aromas.',
                'sort_order' => 3,
                'items' => [
                    [
                        'name' => 'Aura Signature Dal Makhani',
                        'description' => 'Black lentils slow cooked overnight over charcoal embers, finished with butter and clotted cream.',
                        'price' => 390,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/dal-makhani.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Old Delhi Butter Chicken (1950s Recipe)',
                        'description' => 'Tandoor-pulled chicken braised in a silky reduction of ripe tomatoes, Kashmiri chillies, and fresh fenugreek leaves.',
                        'price' => 520,
                        'dietary_type' => 'non-veg',
                        'image' => 'images/dishes/butter-chicken.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Raan Rogan Josh (Kashmiri Slow Braise)',
                        'description' => 'Tender lamb shank stewed in ratanjot infused Kashmiri chilli gravy with mace and dry ginger.',
                        'price' => 640,
                        'dietary_type' => 'non-veg',
                        'image' => 'images/dishes/rogan-josh.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => true,
                    ],
                    [
                        'name' => 'Paneer Lababdar Makhana',
                        'description' => 'Soft paneer cubes simmered in a spiced tomato-cashew satin gravy with popped lotus seeds.',
                        'price' => 430,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/paneer-lababdar.jpg',
                        'is_chef_special' => false,
                        'is_spicy' => false,
                    ],
                ]
            ],
            [
                'name' => 'Dum Biryanis & Fragrant Rice',
                'slug' => 'biryani-rice',
                'description' => 'Fragrant aged basmati sealed in clay pots with saffron, mint, and pure ghee.',
                'sort_order' => 4,
                'items' => [
                    [
                        'name' => 'Lucknowi Gosht Dum Biryani',
                        'description' => 'Prime cut mutton steeped in saffron milk, cooked in purdah with long-grain basmati and rose water.',
                        'price' => 580,
                        'dietary_type' => 'non-veg',
                        'image' => 'images/dishes/lucknowi-biryani.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Subz-E-Nawabi Dum Biryani',
                        'description' => 'Garden fresh vegetables, baby corn, and paneer layered with fragrant saffron rice and caramelized onions.',
                        'price' => 420,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/veg-dum-biryani.jpg',
                        'is_chef_special' => false,
                        'is_spicy' => false,
                    ],
                ]
            ],
            [
                'name' => 'Artisanal Breads',
                'slug' => 'breads',
                'description' => 'Hand-stretched dough baked fresh inside tandoor ovens.',
                'sort_order' => 5,
                'items' => [
                    [
                        'name' => 'Garlic & Herb Butter Naan',
                        'description' => 'Refined flour bread topped with minced roasted garlic and fresh coriander butter.',
                        'price' => 95,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/garlic-naan.jpg',
                        'is_chef_special' => false,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Chur-Chur Truffle Paratha',
                        'description' => 'Multi-layered flaky crushed paratha laced with butter and roasted cumin.',
                        'price' => 130,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/chur-chur-kulcha.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                ]
            ],
            [
                'name' => 'Decadent Desserts',
                'slug' => 'desserts',
                'description' => 'Sweet finales crafted by our pastry masters.',
                'sort_order' => 6,
                'items' => [
                    [
                        'name' => 'Gulab Jamun Flambé with Rabdi Parfait',
                        'description' => 'Gold-leaf adorned warm gulab jamun flambéed with orange zest liqueur, resting on chilled saffron rabdi.',
                        'price' => 280,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/shahi-tukda.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Baked Rasmalai Tres Leches',
                        'description' => 'Sponge soaked in three fragrant saffron-cardamom milks, topped with slivered pistachios.',
                        'price' => 310,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/saffron-phirni.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                ]
            ],
            [
                'name' => 'Mocktails & Elixirs',
                'slug' => 'beverages',
                'description' => 'Handcrafted botanical concoctions and refreshing chilled sodas.',
                'sort_order' => 7,
                'items' => [
                    [
                        'name' => 'Aura Emerald Velvet Cooler',
                        'description' => 'Kiwi purée, crushed fresh mint, cucumber ribbons, elderflower tonic, and sparkling lime soda.',
                        'price' => 240,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/emerald-mocktail.jpg',
                        'is_chef_special' => true,
                        'is_spicy' => false,
                    ],
                    [
                        'name' => 'Royal Saffron Rose Shikanji',
                        'description' => 'Crushed rock salt, fresh lemon juice, Kashmiri rose water, and strands of pure saffron.',
                        'price' => 210,
                        'dietary_type' => 'veg',
                        'image' => 'images/dishes/saffron-thandai.jpg',
                        'is_chef_special' => false,
                        'is_spicy' => false,
                    ],
                ]
            ],
        ];

        foreach ($categoriesData as $catData) {
            $items = $catData['items'];
            unset($catData['items']);

            $category = Category::firstOrCreate(['slug' => $catData['slug']], $catData);

            foreach ($items as $index => $itemData) {
                MenuItem::updateOrCreate(
                    [
                        'category_id' => $category->id,
                        'name' => $itemData['name'],
                    ],
                    array_merge($itemData, [
                        'slug' => Str::slug($itemData['name']),
                        'sort_order' => $index + 1,
                        'is_available' => true,
                    ])
                );
            }
        }

        // 5. Initial QR Codes
        $generalQr = QrCode::firstOrCreate(
            ['code' => 'AURA-GEN-REVIEW'],
            [
                'title' => 'Main Restaurant Standee QR',
                'type' => 'general',
                'target_url' => url('/review/AURA-GEN-REVIEW'),
                'scan_count' => 142,
                'review_count' => 88,
                'google_clicks' => 64,
                'is_active' => true,
            ]
        );

        for ($t = 1; $t <= 5; $t++) {
            $tableCode = 'AURA-T' . str_pad($t, 2, '0', STR_PAD_LEFT);
            QrCode::firstOrCreate(
                ['code' => $tableCode],
                [
                    'title' => 'Table ' . $t . ' Velvet Booth',
                    'type' => 'table',
                    'table_number' => (string)$t,
                    'target_url' => url('/review/' . $tableCode),
                    'scan_count' => rand(25, 60),
                    'review_count' => rand(15, 30),
                    'google_clicks' => rand(8, 20),
                    'is_active' => true,
                ]
            );
        }

        // 6. Genuine Customer Reviews
        $sampleReviews = [
            [
                'customer_name' => 'Vikramaditya Roy',
                'customer_phone' => '+91 98201 11223',
                'rating' => 5,
                'topics' => ['Restaurant Ambience', 'Food Quality', 'Overall Experience'],
                'suggested_review' => 'Had an exceptional dining experience at AURA Restaurant! The lush emerald ambiance, warm hospitality, and outstanding food made our visit truly unforgettable.',
                'final_review' => 'Had an exceptional dining experience at AURA Restaurant! The lush emerald ambiance, warm hospitality, and outstanding food made our visit truly unforgettable. The Truffle Paneer and Old Delhi Butter Chicken are absolute masterpieces. Highly recommended!',
                'language' => 'en',
                'clicked_google_review' => true,
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Pooja Agarwal',
                'customer_phone' => '+91 97112 33445',
                'rating' => 5,
                'topics' => ['Taste & Flavour', 'Service Quality'],
                'suggested_review' => 'AURA Restaurant ka experience ekdum next level tha! Interior aur ambience bohot aesthetic hai.',
                'final_review' => 'AURA Restaurant ka experience ekdum next level tha! Interior aur ambience bohot aesthetic hai. Food quality aur taste 10/10 tha, especially Dal Makhani and Chur Chur Paratha. Staff was also very courteous and polite!',
                'language' => 'hinglish',
                'clicked_google_review' => true,
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Rajesh Sharma',
                'customer_phone' => '+91 94150 99887',
                'rating' => 5,
                'topics' => ['Cleanliness', 'Staff Behaviour', 'Taste & Flavour'],
                'suggested_review' => 'AURA Restaurant में खाना और अनुभव वाकई लाजवाब था! यहाँ का माहौल बहुत शांत और सुंदर है।',
                'final_review' => 'AURA Restaurant में खाना और अनुभव वाकई लाजवाब था! यहाँ का माहौल बहुत शांत और सुंदर है, और स्टाफ का व्यवहार भी बेहद विनम्र था। खासकर मुर्ग टिक्का और दम बिरयानी ने हमारा दिल जीत लिया। फैमिली के साथ आने के लिए बेहतरीन जगह!',
                'language' => 'hi',
                'clicked_google_review' => true,
                'is_approved' => true,
                'is_featured' => true,
            ],
            [
                'customer_name' => 'Meera Nair',
                'customer_phone' => '+91 98450 44556',
                'rating' => 5,
                'topics' => ['Restaurant Ambience', 'Service Quality'],
                'suggested_review' => 'A true culinary gem! From the elegant interior decor to the delectable gourmet dishes, AURA Restaurant sets a whole new benchmark.',
                'final_review' => 'A true culinary gem! From the elegant green velvet decor to the delectable gourmet dishes, AURA Restaurant sets a whole new benchmark in fine dining. Celebrated our anniversary here and the staff made it feel extra special.',
                'language' => 'en',
                'clicked_google_review' => true,
                'is_approved' => true,
                'is_featured' => true,
            ],
        ];

        foreach ($sampleReviews as $rev) {
            Review::firstOrCreate(
                ['customer_name' => $rev['customer_name']],
                array_merge($rev, ['qr_code_id' => $generalQr->id])
            );
        }

        // 7. Sample Upcoming Reservation
        Reservation::firstOrCreate(
            ['booking_reference' => 'AURA-RES-DEMO01'],
            [
                'customer_name' => 'Ananya Deshmukh',
                'customer_email' => 'ananya@example.com',
                'customer_phone' => '+91 98330 12345',
                'guest_count' => 4,
                'reservation_date' => now()->addDays(1)->toDateString(),
                'reservation_time' => '19:30:00',
                'table_preference' => 'Velvet Booth by the Window',
                'special_requests' => 'Family birthday celebration, would love a quiet corner.',
                'status' => 'confirmed',
                'admin_notes' => 'Decorate table with fresh carnations. Noted anniversary complimentary dessert.',
            ]
        );
    }
}
