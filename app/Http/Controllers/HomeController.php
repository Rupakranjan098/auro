<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Reservation;
use App\Models\RestaurantTable;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->with(['menuItems' => function ($q) {
            $q->where('is_available', true)->take(6);
        }])->orderBy('sort_order')->get();

        $featuredDishes = MenuItem::where('is_chef_special', true)
            ->where('is_available', true)
            ->take(6)
            ->get();

        $testimonials = Review::where('is_approved', true)
            ->where('is_featured', true)
            ->orderByDesc('rating')
            ->take(6)
            ->get();

        if ($testimonials->isEmpty()) {
            $testimonials = Review::where('is_approved', true)
                ->where('rating', '>=', 4)
                ->latest()
                ->take(6)
                ->get();
        }

        $restaurantName = Setting::get('restaurant_name', 'AURA Restaurant');
        $tagline = Setting::get('restaurant_tagline', 'The Essence of Fine Dining & Culinary Artistry');
        $phone = Setting::get('restaurant_phone', '+91 98765 43210');
        $whatsapp = Setting::get('restaurant_whatsapp', '919876543210');
        $address = Setting::get('restaurant_address', 'Grand Avenue, Luxury Plaza, Civil Lines');
        $openingHours = Setting::get('opening_hours', 'Mon - Sun: 11:00 AM - 11:30 PM');

        return view('pages.home', compact(
            'categories',
            'featuredDishes',
            'testimonials',
            'restaurantName',
            'tagline',
            'phone',
            'whatsapp',
            'address',
            'openingHours'
        ));
    }

    /**
     * Digital Customer Menu with Table Identification
     * Supports /menu, /menu/{token}, /menu?table=01, /digital-menu
     */
    public function menu(Request $request, ?string $token = null)
    {
        // 1. Identify Table from URL route token or query parameter
        $tableParam = $token ?? $request->query('table');
        $activeTable = null;

        if ($tableParam) {
            $activeTable = RestaurantTable::where('qr_token', $tableParam)
                ->orWhere('table_number', $tableParam)
                ->first();

            if ($activeTable && $activeTable->is_active) {
                session([
                    'dining_table_id' => $activeTable->id,
                    'dining_table_number' => $activeTable->table_number,
                    'dining_table_name' => $activeTable->name,
                    'dining_table_token' => $activeTable->qr_token,
                ]);
            }
        } elseif (session()->has('dining_table_id')) {
            $activeTable = RestaurantTable::find(session('dining_table_id'));
        }

        // 2. Load Categories & Items
        $categories = Category::where('is_active', true)->orderBy('sort_order')->get();
        $selectedCategory = $request->query('category');
        $dietaryFilter = $request->query('type');
        $search = $request->query('q');

        $query = MenuItem::where('is_available', true)->with('category');

        if ($selectedCategory) {
            $query->whereHas('category', function ($q) use ($selectedCategory) {
                $q->where('slug', $selectedCategory);
            });
        }

        if ($dietaryFilter && in_array($dietaryFilter, ['veg', 'non-veg', 'vegan', 'egg'])) {
            $query->where('dietary_type', $dietaryFilter);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $menuItems = $query->orderBy('sort_order')->get();

        // 3. Check for previous active orders on this table (for multiple order tracking)
        $tableOrders = collect();
        if ($activeTable) {
            $tableOrders = \App\Models\Order::where('restaurant_table_id', $activeTable->id)
                ->whereDate('created_at', today())
                ->where('order_status', '!=', 'cancelled')
                ->with('items')
                ->latest()
                ->get();
        }

        return view('pages.menu', compact(
            'categories',
            'menuItems',
            'selectedCategory',
            'dietaryFilter',
            'search',
            'activeTable',
            'tableOrders'
        ));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function bookTable(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'required|email|max:150',
            'customer_phone' => 'required|string|max:20',
            'guest_count' => 'required|integer|min:1|max:50',
            'reservation_date' => 'required|date|after_or_equal:today',
            'reservation_time' => 'required|string',
            'table_preference' => 'nullable|string|max:100',
            'special_requests' => 'nullable|string|max:500',
        ]);

        $validated['booking_reference'] = Reservation::generateReference();
        $validated['status'] = 'pending';

        $reservation = Reservation::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Table reservation received! Our concierge will contact you to confirm.',
            'booking_reference' => $reservation->booking_reference,
            'reservation' => $reservation,
        ]);
    }
}
