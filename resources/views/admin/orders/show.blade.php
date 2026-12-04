@extends('admin.layouts.admin')

@section('title', 'Order #' . $order->order_number . ' | AURA Admin')

@section('admin-content')
<div class="space-y-8 max-w-4xl">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs text-gold-400 hover:underline flex items-center gap-1.5 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Orders List
            </a>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Order Details #{{ $order->order_number }}</h1>
            <span class="text-xs text-gray-400">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</span>
        </div>

        <!-- Kitchen Status Update Form -->
        <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="flex items-center gap-2">
            @csrf
            <select name="order_status" class="bg-emerald-950 border border-gold-500/40 rounded-xl px-3 py-2 text-xs text-white focus:outline-none font-bold uppercase">
                <option value="received" {{ $order->order_status === 'received' ? 'selected' : '' }}>Received</option>
                <option value="preparing" {{ $order->order_status === 'preparing' ? 'selected' : '' }}>Preparing</option>
                <option value="ready" {{ $order->order_status === 'ready' ? 'selected' : '' }}>Ready to Serve</option>
                <option value="delivered" {{ $order->order_status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ $order->order_status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider">
                Update Status
            </button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Customer & Service -->
        <div class="admin-card rounded-2xl p-5 border border-gold-500/20 text-xs space-y-2.5">
            <h4 class="font-bold text-gold-300 uppercase tracking-wider border-b border-emerald-900/60 pb-2">Customer Info</h4>
            <div class="flex justify-between">
                <span class="text-gray-400">Customer Name</span>
                <span class="font-bold text-white">{{ $order->customer_name }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Phone</span>
                <span class="font-mono text-white">{{ $order->customer_phone }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Service Mode</span>
                <span class="font-bold uppercase text-gold-400">{{ $order->order_type }}</span>
            </div>
            @if($order->table_number)
            <div class="flex justify-between">
                <span class="text-gray-400">Table Number</span>
                <span class="font-bold text-white">{{ $order->table_number }}</span>
            </div>
            @endif
            @if($order->delivery_address)
            <div class="pt-2 border-t border-emerald-900/60">
                <span class="text-gray-400 block mb-1">Delivery Address</span>
                <p class="text-white">{{ $order->delivery_address }}, {{ $order->delivery_city }} ({{ $order->delivery_pincode }})</p>
            </div>
            @endif
        </div>

        <!-- Payment Info -->
        <div class="admin-card rounded-2xl p-5 border border-gold-500/20 text-xs space-y-2.5">
            <h4 class="font-bold text-gold-300 uppercase tracking-wider border-b border-emerald-900/60 pb-2">Payment Info</h4>
            <div class="flex justify-between">
                <span class="text-gray-400">Payment Status</span>
                <span class="font-bold uppercase text-emerald-300">{{ $order->payment_status }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Payment Method</span>
                <span class="text-white uppercase">{{ $order->payment_method ?? 'Not specified' }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-400">Total Charged</span>
                <span class="font-serif text-lg font-bold text-gold-400">₹{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

    </div>

    <!-- Items List -->
    <div class="admin-card rounded-2xl border border-gold-500/20 overflow-hidden shadow-xl">
        <div class="p-4 bg-emerald-950 border-b border-emerald-900/80 font-bold text-xs uppercase tracking-wider text-gold-300">
            Ordered Delicacies
        </div>
        <table class="w-full text-left text-xs">
            <thead class="bg-emerald-900/40 text-gray-400">
                <tr>
                    <th class="p-3 pl-4">Dish</th>
                    <th class="p-3 text-center">Qty</th>
                    <th class="p-3 text-right">Price</th>
                    <th class="p-3 pr-4 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-emerald-900/60 text-gray-300">
                @foreach($order->items as $item)
                <tr>
                    <td class="p-3 pl-4 font-semibold text-white">{{ $item->item_name }}</td>
                    <td class="p-3 text-center font-bold">{{ $item->quantity }}</td>
                    <td class="p-3 text-right">₹{{ number_format($item->item_price, 2) }}</td>
                    <td class="p-3 pr-4 text-right font-serif font-bold text-white">₹{{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection

