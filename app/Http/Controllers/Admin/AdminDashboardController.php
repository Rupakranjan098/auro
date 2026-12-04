<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\QrCode;
use App\Models\QrScan;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $today = now()->toDateString();

        // Metrics
        $todayOrdersCount = Order::whereDate('created_at', $today)->count();
        $todayRevenue = Payment::where('status', 'successful')->whereDate('paid_at', $today)->sum('amount');
        $totalRevenue = Payment::where('status', 'successful')->sum('amount');
        $pendingReservations = Reservation::where('status', 'pending')->count();
        $totalReviews = Review::count();
        $averageRating = Review::avg('rating') ?: 5.0;
        $totalQrScans = QrCode::sum('scan_count');
        $googleClicks = QrCode::sum('google_clicks');

        // Recent Orders
        $recentOrders = Order::with('items')->latest()->take(6)->get();

        // Upcoming reservations
        $upcomingReservations = Reservation::where('reservation_date', '>=', $today)
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('reservation_date')
            ->orderBy('reservation_time')
            ->take(5)
            ->get();

        // Recent reviews
        $recentReviews = Review::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'todayOrdersCount',
            'todayRevenue',
            'totalRevenue',
            'pendingReservations',
            'totalReviews',
            'averageRating',
            'totalQrScans',
            'googleClicks',
            'recentOrders',
            'upcomingReservations',
            'recentReviews'
        ));
    }
}

