@extends('layouts.app')

@section('title', 'Payment Unsuccessful | AURA Restaurant')

@section('content')
<div class="py-20 bg-[#041411] min-h-[75vh] flex items-center justify-center">
    <div class="max-w-lg w-full mx-auto px-4 sm:px-6">
        <div class="glass-card rounded-3xl p-8 sm:p-10 border-2 border-red-500/50 shadow-2xl text-center space-y-6">
            <div class="w-20 h-20 rounded-full bg-red-500/20 border-2 border-red-400 text-red-400 text-3xl flex items-center justify-center mx-auto shadow-2xl">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div>
                <span class="text-xs uppercase tracking-[0.3em] text-red-400 font-bold block mb-1">Transaction Not Completed</span>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Payment Failed</h1>
                <p class="text-xs text-gray-300 mt-2 leading-relaxed">
                    {{ $reason ?? 'The payment could not be authorized or was rejected by your bank.' }}
                </p>
            </div>

            @if($payment)
            <div class="p-4 rounded-xl bg-emerald-950/80 border border-gold-500/20 text-xs text-left space-y-2 text-gray-300">
                <div class="flex justify-between">
                    <span class="text-gray-400">Order Number</span>
                    <span class="font-serif text-white font-bold">#{{ $payment->order?->order_number }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">Amount</span>
                    <span class="font-bold text-gold-400">₹{{ number_format($payment->amount, 2) }}</span>
                </div>
            </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                @if($payment && $payment->order)
                <a href="{{ route('payment.initiate', ['order_id' => $payment->order->id, 'gateway' => $payment->gateway]) }}" class="w-full py-3.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider">
                    <i class="fa-solid fa-rotate-right mr-1.5"></i> Retry Payment
                </a>
                @endif
                <a href="{{ route('cart') }}" class="w-full py-3.5 rounded-full btn-outline-gold text-xs font-bold uppercase tracking-wider">
                    Return to Cart
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

