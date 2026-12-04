@extends('admin.layouts.admin')

@section('title', 'Payment Transactions Dashboard | AURA Restaurant')

@section('admin-content')
<div class="space-y-8">
    
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Payment Transactions & Revenue</h1>
            <p class="text-xs text-gray-400 mt-1">Real-time gateway settlements, ledger analytics, and refund management.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.settings.payment-gateways') }}" class="px-4 py-2.5 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-sliders"></i> Configure Gateways
            </a>
        </div>
    </div>

    <!-- 6 KPI Metric Cards (Mandatory per Section 6) -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
        <!-- 1. Total Transactions -->
        <div class="admin-card rounded-2xl p-4 border border-gold-500/20 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-gray-400 block mb-1">Total Transactions</span>
            <span class="font-serif text-2xl font-bold text-white">{{ number_format($totalTransactions) }}</span>
            <span class="text-[10px] text-gray-400 block mt-1">All gateway events</span>
        </div>

        <!-- 2. Successful Payments -->
        <div class="admin-card rounded-2xl p-4 border border-emerald-500/30 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-emerald-400 block mb-1">Successful</span>
            <span class="font-serif text-2xl font-bold text-emerald-300">{{ number_format($successfulPayments) }}</span>
            <span class="text-[10px] text-emerald-400 block mt-1">Settled & verified</span>
        </div>

        <!-- 3. Pending Payments -->
        <div class="admin-card rounded-2xl p-4 border border-amber-500/30 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-amber-400 block mb-1">Pending</span>
            <span class="font-serif text-2xl font-bold text-amber-300">{{ number_format($pendingPayments) }}</span>
            <span class="text-[10px] text-amber-400 block mt-1">Awaiting callback</span>
        </div>

        <!-- 4. Failed Payments -->
        <div class="admin-card rounded-2xl p-4 border border-red-500/30 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-red-400 block mb-1">Failed</span>
            <span class="font-serif text-2xl font-bold text-red-300">{{ number_format($failedPayments) }}</span>
            <span class="text-[10px] text-red-400 block mt-1">Declined or cancelled</span>
        </div>

        <!-- 5. Total Revenue -->
        <div class="admin-card rounded-2xl p-4 border border-gold-500/40 shadow-lg bg-gradient-to-br from-emerald-950 to-[#0b2f27]">
            <span class="text-[10px] uppercase tracking-wider text-gold-400 block mb-1">Total Revenue</span>
            <span class="font-serif text-2xl font-bold text-gold-400">₹{{ number_format($totalRevenue, 2) }}</span>
            <span class="text-[10px] text-gold-300 block mt-1">Gross paid revenue</span>
        </div>

        <!-- 6. Refund Amount -->
        <div class="admin-card rounded-2xl p-4 border border-purple-500/30 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-purple-400 block mb-1">Refund Amount</span>
            <span class="font-serif text-2xl font-bold text-purple-300">₹{{ number_format($refundAmount, 2) }}</span>
            <span class="text-[10px] text-purple-400 block mt-1">Total refunded</span>
        </div>
    </div>

    <!-- Filter Bar (Mandatory per Section 6) -->
    <div class="admin-card rounded-2xl p-4 border border-gold-500/20 shadow-lg">
        <form action="{{ route('admin.payments.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
            <div>
                <label class="block text-[10px] uppercase tracking-wider text-gray-400 mb-1">Search ID / Order / Customer</label>
                <input type="text" name="search" value="{{ $search }}" placeholder="TXN reference, Order #..." class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-400">
            </div>

            <div>
                <label class="block text-[10px] uppercase tracking-wider text-gray-400 mb-1">Payment Status</label>
                <select name="status" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-400">
                    <option value="">All Statuses</option>
                    <option value="successful" {{ $status === 'successful' ? 'selected' : '' }}>Successful</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ $status === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] uppercase tracking-wider text-gray-400 mb-1">Gateway Provider</label>
                <select name="gateway" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none focus:border-gold-400">
                    <option value="">All Gateways</option>
                    <option value="razorpay" {{ $gateway === 'razorpay' ? 'selected' : '' }}>Razorpay</option>
                    <option value="stripe" {{ $gateway === 'stripe' ? 'selected' : '' }}>Stripe</option>
                    <option value="cashfree" {{ $gateway === 'cashfree' ? 'selected' : '' }}>Cashfree</option>
                    <option value="cod" {{ $gateway === 'cod' ? 'selected' : '' }}>Cash / Counter</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] uppercase tracking-wider text-gray-400 mb-1">Date Range</label>
                <div class="grid grid-cols-2 gap-1.5">
                    <input type="date" name="date_from" value="{{ $dateFrom }}" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-2 py-2 text-[11px] text-white focus:outline-none">
                    <input type="date" name="date_to" value="{{ $dateTo }}" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-2 py-2 text-[11px] text-white focus:outline-none">
                </div>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full py-2 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider">
                    Apply Filter
                </button>
                @if($search || $status || $gateway || $dateFrom || $dateTo)
                <a href="{{ route('admin.payments.index') }}" class="p-2 rounded-xl bg-gray-800 text-gray-300 hover:text-white" title="Reset Filters">
                    <i class="fa-solid fa-rotate-left text-xs"></i>
                </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Transactions Table (Mandatory per Section 6) -->
    <div class="admin-card rounded-2xl border border-gold-500/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-emerald-950 text-gold-300 uppercase tracking-wider font-semibold border-b border-emerald-900/80">
                    <tr>
                        <th class="p-4">Transaction ID</th>
                        <th class="p-4">Order ID</th>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Gateway</th>
                        <th class="p-4">Amount</th>
                        <th class="p-4">Payment Status</th>
                        <th class="p-4">Payment Date</th>
                        <th class="p-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-900/60 text-gray-300">
                    @forelse($payments as $p)
                    <tr class="hover:bg-emerald-900/30 transition">
                        <td class="p-4 font-mono text-white font-bold">{{ $p->transaction_id }}</td>
                        <td class="p-4 font-serif text-gold-300 font-semibold">
                            @if($p->order)
                            <a href="{{ route('admin.orders.show', $p->order->id) }}" class="hover:underline">
                                #{{ $p->order->order_number }}
                            </a>
                            @else
                            N/A
                            @endif
                        </td>
                        <td class="p-4">
                            <span class="text-white font-medium block">{{ $p->order?->customer_name ?? 'Guest Diner' }}</span>
                            <span class="text-[10px] text-gray-400">{{ $p->order?->customer_phone }}</span>
                        </td>
                        <td class="p-4 uppercase font-bold text-[11px] text-gray-300">
                            {{ $p->gateway }}
                        </td>
                        <td class="p-4 font-serif text-sm font-bold text-white">
                            ₹{{ number_format($p->amount, 2) }}
                        </td>
                        <td class="p-4">
                            @if($p->status === 'successful')
                            <span class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-500/40 text-[10px] font-bold uppercase tracking-wider">
                                Successful
                            </span>
                            @elseif($p->status === 'pending')
                            <span class="px-2.5 py-1 rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/40 text-[10px] font-bold uppercase tracking-wider">
                                Pending
                            </span>
                            @elseif($p->status === 'refunded')
                            <span class="px-2.5 py-1 rounded-full bg-purple-500/20 text-purple-300 border border-purple-500/40 text-[10px] font-bold uppercase tracking-wider">
                                Refunded
                            </span>
                            @else
                            <span class="px-2.5 py-1 rounded-full bg-red-500/20 text-red-300 border border-red-500/40 text-[10px] font-bold uppercase tracking-wider">
                                {{ ucfirst($p->status) }}
                            </span>
                            @endif
                        </td>
                        <td class="p-4 text-gray-400">
                            {{ $p->paid_at ? $p->paid_at->format('M d, Y h:i A') : $p->created_at->format('M d, Y h:i A') }}
                        </td>
                        <td class="p-4 text-right">
                            <a href="{{ route('admin.payments.show', $p->id) }}" class="px-3 py-1.5 rounded-lg bg-emerald-900 hover:bg-gold-500 hover:text-emerald-950 text-gold-300 text-[11px] font-bold uppercase tracking-wider transition inline-flex items-center gap-1">
                                View Details
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-400">
                            No payment transactions matching your filter criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-emerald-900/80">
            {{ $payments->links() }}
        </div>
    </div>

</div>
@endsection

