@extends('admin.layouts.admin')

@section('title', 'Kitchen Orders Management | AURA Admin')

@section('admin-content')
<div class="space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Kitchen Orders Pipeline</h1>
            <p class="text-xs text-gray-400 mt-1">Manage order statuses from received, cooking, plating, to table delivery.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="admin-card rounded-2xl p-4 border border-gold-500/20 shadow-lg">
        <form action="{{ route('admin.orders.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div>
                <input type="text" name="search" value="{{ $search }}" placeholder="Search Order #, Customer, Table..." class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-400">
            </div>
            <div>
                <select name="status" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none">
                    <option value="">All Kitchen Statuses</option>
                    <option value="received" {{ $status === 'received' ? 'selected' : '' }}>Received</option>
                    <option value="preparing" {{ $status === 'preparing' ? 'selected' : '' }}>Preparing (In Kitchen)</option>
                    <option value="ready" {{ $status === 'ready' ? 'selected' : '' }}>Ready to Serve</option>
                    <option value="delivered" {{ $status === 'delivered' ? 'selected' : '' }}>Delivered / Completed</option>
                    <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div>
                <select name="payment_status" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none">
                    <option value="">All Payment Statuses</option>
                    <option value="paid" {{ $paymentStatus === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ $paymentStatus === 'pending' ? 'selected' : '' }}>Pending Payment</option>
                    <option value="refunded" {{ $paymentStatus === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider">
                    Filter Orders
                </button>
            </div>
        </form>
    </div>

    <!-- Orders Table -->
    <div class="admin-card rounded-2xl border border-gold-500/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-emerald-950 text-gold-300 uppercase tracking-wider font-semibold border-b border-emerald-900/80">
                    <tr>
                        <th class="p-4">Order Ref</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Type / Location</th>
                        <th class="p-4">Items</th>
                        <th class="p-4">Total Amount</th>
                        <th class="p-4">Payment</th>
                        <th class="p-4">Status Pipeline</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-900/60 text-gray-300">
                    @forelse($orders as $order)
                    <tr class="hover:bg-emerald-900/30 transition">
                        <td class="p-4 font-serif font-bold text-white">#{{ $order->order_number }}</td>
                        <td class="p-4">
                            <span class="text-white font-medium block">{{ $order->customer_name }}</span>
                            <span class="text-[10px] text-gray-400">{{ $order->customer_phone }}</span>
                        </td>
                        <td class="p-4 uppercase font-bold text-[11px] text-gold-300">
                            {{ $order->order_type }}
                            @if($order->table_number)
                            <span class="text-gray-400 block font-normal capitalize">{{ $order->table_number }}</span>
                            @endif
                        </td>
                        <td class="p-4">{{ $order->items->count() }} dish(es)</td>
                        <td class="p-4 font-serif text-sm font-bold text-white">₹{{ number_format($order->total_amount, 2) }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : 'bg-amber-500/20 text-amber-300 border border-amber-500/40' }}">
                                {{ $order->payment_status }}
                            </span>
                        </td>
                        <td class="p-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-900 text-white border border-gold-500/40">
                                {{ $order->order_status }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="px-3 py-1.5 rounded-lg btn-gold text-xs font-bold uppercase tracking-wider inline-block">
                                View Order
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-400">No orders found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-emerald-900/80">
            {{ $orders->links() }}
        </div>
    </div>

</div>
@endsection

