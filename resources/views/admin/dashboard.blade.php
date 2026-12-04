@extends('admin.layouts.admin')

@section('title', 'Admin Dashboard Overview | AURA Restaurant')

@section('admin-content')
<div class="space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-3xl font-bold text-white">Culinary Command Center</h1>
            <p class="text-xs text-gray-400 mt-1">Real-time restaurant operations, orders, revenue, and customer feedback analytics.</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="text-xs text-gold-400 font-semibold bg-emerald-950 px-3 py-1.5 rounded-xl border border-gold-500/30">
                <i class="fa-regular fa-calendar mr-1.5"></i> {{ date('l, d F Y') }}
            </span>
        </div>
    </div>

    <!-- Quick Stats Metric Grid -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="admin-card rounded-2xl p-5 border border-gold-500/30 shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Today's Orders</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-900 text-gold-400 flex items-center justify-center text-sm"><i class="fa-solid fa-receipt"></i></span>
            </div>
            <div class="font-serif text-3xl font-bold text-white mt-3">{{ $todayOrdersCount }}</div>
            <span class="text-[11px] text-emerald-400 mt-1 block">Live kitchen queue</span>
        </div>

        <div class="admin-card rounded-2xl p-5 border border-gold-500/30 shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Today's Revenue</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-900 text-gold-400 flex items-center justify-center text-sm"><i class="fa-solid fa-indian-rupee-sign"></i></span>
            </div>
            <div class="font-serif text-3xl font-bold text-gold-400 mt-3">₹{{ number_format($todayRevenue, 0) }}</div>
            <span class="text-[11px] text-gray-400 mt-1 block">Total: ₹{{ number_format($totalRevenue, 0) }}</span>
        </div>

        <div class="admin-card rounded-2xl p-5 border border-gold-500/30 shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">Pending Bookings</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-900 text-gold-400 flex items-center justify-center text-sm"><i class="fa-solid fa-chair"></i></span>
            </div>
            <div class="font-serif text-3xl font-bold text-amber-300 mt-3">{{ $pendingReservations }}</div>
            <span class="text-[11px] text-amber-400 mt-1 block">Awaiting table confirmation</span>
        </div>

        <div class="admin-card rounded-2xl p-5 border border-gold-500/30 shadow-xl">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-gray-400">QR Scans / Reviews</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-900 text-gold-400 flex items-center justify-center text-sm"><i class="fa-solid fa-qrcode"></i></span>
            </div>
            <div class="font-serif text-3xl font-bold text-white mt-3">{{ $totalQrScans }} / {{ $totalReviews }}</div>
            <span class="text-[11px] text-gold-300 mt-1 block">{{ number_format($averageRating, 1) }} ★ Average Rating</span>
        </div>
    </div>

    <!-- Live Orders & Upcoming Reservations Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Live Orders Table -->
        <div class="lg:col-span-7 admin-card rounded-2xl border border-gold-500/20 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-emerald-900/80">
                <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-fire-burner text-gold-400"></i> Active Kitchen Orders
                </h3>
                <a href="{{ route('admin.orders.index') }}" class="text-xs text-gold-400 hover:underline">View All</a>
            </div>

            <div class="divide-y divide-emerald-900/60">
                @forelse($recentOrders as $order)
                <div class="py-3 flex items-center justify-between text-xs">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-serif font-bold text-white">#{{ $order->order_number }}</span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] uppercase font-bold {{ $order->order_status === 'received' ? 'bg-amber-900/60 text-amber-300 border border-amber-500/40' : 'bg-emerald-900/60 text-emerald-300 border border-emerald-500/40' }}">
                                {{ $order->order_status }}
                            </span>
                        </div>
                        <span class="text-gray-400 mt-0.5 block">
                            {{ $order->customer_name }} • {{ $order->items->count() }} item(s) • {{ $order->table_number ?? 'Pickup' }}
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="font-serif text-sm font-bold text-gold-400 block">₹{{ number_format($order->total_amount, 2) }}</span>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-[10px] text-gold-300 hover:underline">Manage</a>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-gray-500 text-xs">No active orders right now.</div>
                @endforelse
            </div>
        </div>

        <!-- Upcoming Reservations Column -->
        <div class="lg:col-span-5 admin-card rounded-2xl border border-gold-500/20 p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-emerald-900/80">
                <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2">
                    <i class="fa-regular fa-calendar-check text-gold-400"></i> Upcoming Table Guests
                </h3>
                <a href="{{ route('admin.reservations.index') }}" class="text-xs text-gold-400 hover:underline">View Schedule</a>
            </div>

            <div class="space-y-3">
                @forelse($upcomingReservations as $res)
                <div class="p-3.5 rounded-xl bg-emerald-950/70 border border-gold-500/20 text-xs space-y-1">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-white">{{ $res->customer_name }} ({{ $res->guest_count }} Guests)</span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $res->status === 'confirmed' ? 'bg-emerald-800 text-emerald-200' : 'bg-amber-800 text-amber-200' }}">
                            {{ $res->status }}
                        </span>
                    </div>
                    <div class="text-gray-400 text-[11px] flex justify-between">
                        <span><i class="fa-regular fa-clock text-gold-400 mr-1"></i> {{ date('h:i A', strtotime($res->reservation_time)) }}</span>
                        <span class="text-gold-300 font-medium">{{ $res->table_preference }}</span>
                    </div>
                </div>
                @empty
                <div class="py-8 text-center text-gray-500 text-xs">No upcoming reservations for today.</div>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Live Customer Reviews Stream -->
    <div class="admin-card rounded-2xl border border-gold-500/20 p-6 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-star text-gold-400"></i> Recent Customer Reviews & QR Feedback
            </h3>
            <a href="{{ route('admin.qr-reviews.index') }}" class="text-xs text-gold-400 hover:underline">All Reviews & Standees</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($recentReviews as $rev)
            <div class="p-4 rounded-xl bg-emerald-950/80 border border-gold-500/20 text-xs flex flex-col justify-between space-y-2">
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-bold text-white">{{ $rev->customer_name }}</span>
                        <span class="text-gold-400 font-bold">{{ $rev->rating }} ★</span>
                    </div>
                    <p class="text-gray-300 italic line-clamp-3">"{{ $rev->final_review }}"</p>
                </div>
                <div class="pt-2 border-t border-emerald-900/60 text-[10px] text-gray-400 flex justify-between">
                    <span>Language: {{ strtoupper($rev->language) }}</span>
                    <span>{{ $rev->created_at->diffForHumans() }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</div>
@endsection

