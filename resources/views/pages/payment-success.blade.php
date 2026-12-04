@extends('layouts.app')

@section('title', 'Payment Successful | AURA Restaurant')

@section('content')
<div class="py-20 bg-[#041411] min-h-[80vh] flex items-center justify-center">
    <div class="max-w-2xl w-full mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="glass-card rounded-3xl p-8 sm:p-12 border-2 border-emerald-500/50 shadow-2xl text-center space-y-6 relative overflow-hidden">
            
            <!-- Confetti / Success Halo -->
            <div class="w-20 h-20 rounded-full bg-emerald-500/20 border-2 border-emerald-400 text-emerald-400 text-4xl flex items-center justify-center mx-auto shadow-2xl animate-bounce">
                <i class="fa-solid fa-check"></i>
            </div>

            <div>
                <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold block mb-1">Transaction Confirmed</span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-white">Payment Successful!</h1>
                <p class="text-xs text-gray-300 mt-2">
                    Thank you! Your payment has been securely verified and received by our kitchen.
                </p>
            </div>

            <!-- Receipt Summary Ledger -->
            <div class="bg-emerald-950/80 rounded-2xl border border-gold-500/30 p-6 text-xs text-gray-300 space-y-3 text-left">
                <div class="flex justify-between pb-2 border-b border-emerald-900/80">
                    <span class="text-gray-400">Transaction Reference</span>
                    <span class="font-mono font-bold text-white">{{ $payment->transaction_id }}</span>
                </div>
                <div class="flex justify-between pb-2 border-b border-emerald-900/80">
                    <span class="text-gray-400">Order Reference</span>
                    <span class="font-serif font-bold text-gold-400">#{{ $payment->order?->order_number }}</span>
                </div>
                <div class="flex justify-between pb-2 border-b border-emerald-900/80">
                    <span class="text-gray-400">Payment Gateway</span>
                    <span class="font-semibold text-white uppercase">{{ $payment->gateway }}</span>
                </div>
                <div class="flex justify-between pb-2 border-b border-emerald-900/80">
                    <span class="text-gray-400">Payment Method</span>
                    <span class="text-white">{{ $payment->payment_method ?? 'Online' }}</span>
                </div>
                <div class="flex justify-between pb-2 border-b border-emerald-900/80">
                    <span class="text-gray-400">Paid At</span>
                    <span class="text-white">{{ $payment->paid_at ? $payment->paid_at->format('M d, Y h:i A') : now()->format('M d, Y h:i A') }}</span>
                </div>
                <div class="flex justify-between pt-2 items-baseline text-sm">
                    <span class="font-bold text-white">Amount Settled</span>
                    <span class="font-serif text-2xl font-bold text-gold-400">₹{{ number_format($payment->amount, 2) }}</span>
                </div>
            </div>

            <!-- Next Step Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 pt-2">
                @if($payment->order)
                <a href="{{ route('order.confirmation', ['orderNumber' => $payment->order->order_number]) }}" class="w-full sm:w-auto px-8 py-3.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-receipt mr-1.5"></i> View Detailed Bill & Receipt
                </a>
                <a href="{{ route('order.track', ['order' => $payment->order->order_number]) }}" class="w-full sm:w-auto px-8 py-3.5 rounded-full btn-outline-gold text-xs font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-clock-rotate-left mr-1.5"></i> Track Kitchen Progress
                </a>
                @endif
            </div>

            <!-- Review Prompt -->
            <div class="pt-4 border-t border-emerald-900/80 text-xs text-gray-400">
                <span>Enjoying your experience? </span>
                <a href="{{ route('review.page') }}" class="text-gold-400 font-bold hover:underline">
                    Leave an instant AI-powered Review <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

        </div>

    </div>
</div>
@endsection

