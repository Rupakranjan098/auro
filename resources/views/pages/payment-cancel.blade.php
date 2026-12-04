@extends('layouts.app')

@section('title', 'Payment Cancelled | AURA Restaurant')

@section('content')
<div class="py-20 bg-[#041411] min-h-[70vh] flex items-center justify-center">
    <div class="max-w-lg w-full mx-auto px-4 sm:px-6">
        <div class="glass-card rounded-3xl p-8 sm:p-10 border border-gray-600 shadow-2xl text-center space-y-6">
            <div class="w-20 h-20 rounded-full bg-gray-800 text-gray-300 text-3xl flex items-center justify-center mx-auto">
                <i class="fa-solid fa-ban"></i>
            </div>
            <div>
                <span class="text-xs uppercase tracking-[0.3em] text-gray-400 font-bold block mb-1">Session Cancelled</span>
                <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Payment Was Cancelled</h1>
                <p class="text-xs text-gray-400 mt-2">
                    You cancelled the checkout process. Your order is safely saved in our system.
                </p>
            </div>
            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                @if($payment && $payment->order)
                <a href="{{ route('payment.initiate', ['order_id' => $payment->order->id, 'gateway' => $payment->gateway]) }}" class="w-full py-3.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider">
                    Resume Payment
                </a>
                @endif
                <a href="{{ route('home') }}" class="w-full py-3.5 rounded-full btn-outline-gold text-xs font-bold uppercase tracking-wider">
                    Return to Home
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

