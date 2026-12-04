@extends('admin.layouts.admin')

@section('title', 'Transaction #' . $payment->transaction_id . ' | AURA Restaurant')

@section('admin-content')
<div class="space-y-8 max-w-5xl">
    
    <!-- Top Action Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <a href="{{ route('admin.payments.index') }}" class="text-xs text-gold-400 hover:underline flex items-center gap-1.5 mb-2">
                <i class="fa-solid fa-arrow-left"></i> Back to Transactions
            </a>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Payment Transaction Details</h1>
            <span class="font-mono text-xs text-gray-400">ID: {{ $payment->transaction_id }}</span>
        </div>

        <!-- Refund Trigger -->
        @if($payment->status === 'successful')
        <div>
            <button onclick="document.getElementById('refund-modal').classList.remove('hidden')" class="px-5 py-2.5 rounded-xl bg-purple-900/80 hover:bg-purple-800 border border-purple-400 text-purple-200 text-xs font-bold uppercase tracking-wider transition flex items-center gap-2">
                <i class="fa-solid fa-rotate-left"></i> Process Refund
            </button>
        </div>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Transaction Summary Ledger -->
        <div class="admin-card rounded-2xl border border-gold-500/20 p-6 space-y-4 shadow-xl">
            <h3 class="font-serif text-lg font-bold text-white border-b border-emerald-900/80 pb-3">Transaction Summary</h3>
            <div class="space-y-3 text-xs text-gray-300">
                <div class="flex justify-between">
                    <span class="text-gray-400">Gateway Provider</span>
                    <span class="font-bold text-white uppercase">{{ $payment->gateway }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Amount</span>
                    <span class="font-serif text-xl font-bold text-gold-400">₹{{ number_format($payment->amount, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Currency</span>
                    <span class="text-white font-mono">{{ $payment->currency }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Payment Status</span>
                    <span class="font-bold uppercase text-emerald-300">{{ $payment->status }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Payment Method</span>
                    <span class="text-white">{{ $payment->payment_method ?? 'UPI/Card' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Paid Timestamp</span>
                    <span class="text-white">{{ $payment->paid_at ? $payment->paid_at->format('M d, Y h:i:s A') : 'N/A' }}</span>
                </div>
                @if($payment->refund_amount)
                <div class="flex justify-between pt-2 border-t border-purple-900/60 text-purple-300">
                    <span>Refunded Amount</span>
                    <span class="font-bold">₹{{ number_format($payment->refund_amount, 2) }}</span>
                </div>
                <div class="flex justify-between text-purple-300">
                    <span>Refund Reason</span>
                    <span>{{ $payment->refund_reason }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Associated Order -->
        <div class="admin-card rounded-2xl border border-gold-500/20 p-6 space-y-4 shadow-xl">
            <h3 class="font-serif text-lg font-bold text-white border-b border-emerald-900/80 pb-3">Associated Dining Order</h3>
            @if($payment->order)
            <div class="space-y-3 text-xs text-gray-300">
                <div class="flex justify-between">
                    <span class="text-gray-400">Order Number</span>
                    <span class="font-serif font-bold text-gold-400">#{{ $payment->order->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Customer Name</span>
                    <span class="text-white font-semibold">{{ $payment->order->customer_name }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Customer Phone</span>
                    <span class="text-white">{{ $payment->order->customer_phone }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Service Type</span>
                    <span class="font-bold uppercase text-white">{{ $payment->order->order_type }}</span>
                </div>
                <div class="pt-2 border-t border-emerald-900/60">
                    <a href="{{ route('admin.orders.show', $payment->order->id) }}" class="px-4 py-2 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider inline-block">
                        View Full Order & Items
                    </a>
                </div>
            </div>
            @else
            <p class="text-xs text-gray-400">No linked order record.</p>
            @endif
        </div>

    </div>

    <!-- Raw Gateway Payload Inspector -->
    <div class="admin-card rounded-2xl border border-gold-500/20 p-6 space-y-3 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="font-serif text-base font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-code text-gold-400"></i> Gateway Callback Payload (JSON)
            </h3>
            <span class="text-[10px] text-gray-400 font-mono">Encrypted at rest</span>
        </div>
        <pre class="bg-emerald-950 p-4 rounded-xl text-[11px] font-mono text-emerald-300 overflow-x-auto max-h-72 border border-emerald-900/80">{{ json_encode($payment->gateway_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
    </div>

</div>

<!-- Refund Modal (Mandatory per Section 6) -->
<div id="refund-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-md w-full rounded-2xl p-6 border border-purple-500 shadow-2xl space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-serif text-lg font-bold text-white">Process Payment Refund</h3>
            <button onclick="document.getElementById('refund-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <p class="text-xs text-gray-300">
            Execute refund for transaction <strong>{{ $payment->transaction_id }}</strong>. Amount cannot exceed ₹{{ number_format($payment->amount, 2) }}.
        </p>

        <form action="{{ route('admin.payments.refund', $payment->id) }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1">Refund Amount (₹)</label>
                <input type="number" step="0.01" name="amount" value="{{ $payment->amount }}" max="{{ $payment->amount }}" min="1" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-4 py-2.5 text-xs text-white focus:outline-none focus:border-gold-400">
            </div>
            <div>
                <label class="block text-xs font-semibold text-gray-300 mb-1">Reason for Refund</label>
                <textarea name="reason" rows="2" required placeholder="Customer requested cancellation, dish unavailable..." class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-4 py-2 text-xs text-white focus:outline-none focus:border-gold-400"></textarea>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl bg-purple-700 hover:bg-purple-600 text-white font-bold text-xs uppercase tracking-wider transition">
                Confirm & Record Refund
            </button>
        </form>
    </div>
</div>
@endsection

