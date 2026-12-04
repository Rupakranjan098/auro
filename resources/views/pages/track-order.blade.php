@extends('layouts.app')

@section('title', 'Track Your Order | AURA Restaurant')

@section('content')
<div class="py-12 bg-emerald-950/70 border-b border-gold-500/20 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold block mb-1">Live Kitchen Status</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-white">Track Your Dining Order</h1>
    </div>
</div>

<div class="py-16 bg-[#041411]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        
        <!-- Search Order Bar -->
        <form action="{{ route('order.track') }}" method="GET" class="mb-10">
            <div class="flex gap-2">
                <input type="text" name="order" value="{{ $orderNumber }}" required placeholder="Enter Order Number (e.g. AURA-2026...)" class="flex-grow bg-emerald-950 border border-gold-500/30 rounded-xl px-4 py-3 text-sm text-white focus:outline-none focus:border-gold-400">
                <button type="submit" class="px-6 py-3 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider">
                    Track
                </button>
            </div>
        </form>

        @if($order)
        <div class="glass-card rounded-3xl p-8 border border-gold-500/30 shadow-2xl space-y-8">
            <div class="flex items-center justify-between pb-4 border-b border-emerald-900/80">
                <div>
                    <span class="text-xs text-gray-400 block">Order Reference</span>
                    <span class="font-serif text-2xl font-bold text-gold-400">#{{ $order->order_number }}</span>
                </div>
                <div class="text-right">
                    <span class="text-xs text-gray-400 block">Order Mode</span>
                    <span class="text-xs font-bold text-white uppercase">{{ $order->order_type }}</span>
                </div>
            </div>

            <!-- Visual Progress Timeline -->
            @php
                $statuses = ['received', 'preparing', 'ready', 'delivered'];
                $currentIndex = array_search($order->order_status, $statuses);
                if ($currentIndex === false) $currentIndex = 0;
            @endphp

            <div class="relative py-6">
                <div class="absolute top-1/2 left-0 right-0 h-1 bg-emerald-900 -translate-y-1/2 z-0"></div>
                <div class="relative z-10 flex justify-between">
                    <div class="text-center">
                        <div class="w-10 h-10 rounded-full {{ $currentIndex >= 0 ? 'bg-gold-500 text-emerald-950 ring-4 ring-gold-500/30' : 'bg-emerald-900 text-gray-400' }} flex items-center justify-center font-bold text-sm mx-auto mb-2">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 0 ? 'text-gold-300' : 'text-gray-500' }} block">Received</span>
                    </div>

                    <div class="text-center">
                        <div class="w-10 h-10 rounded-full {{ $currentIndex >= 1 ? 'bg-gold-500 text-emerald-950 ring-4 ring-gold-500/30' : 'bg-emerald-900 text-gray-400' }} flex items-center justify-center font-bold text-sm mx-auto mb-2">
                            <i class="fa-solid fa-fire-burner"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 1 ? 'text-gold-300' : 'text-gray-500' }} block">Preparing</span>
                    </div>

                    <div class="text-center">
                        <div class="w-10 h-10 rounded-full {{ $currentIndex >= 2 ? 'bg-gold-500 text-emerald-950 ring-4 ring-gold-500/30' : 'bg-emerald-900 text-gray-400' }} flex items-center justify-center font-bold text-sm mx-auto mb-2">
                            <i class="fa-solid fa-bell-concierge"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 2 ? 'text-gold-300' : 'text-gray-500' }} block">Ready</span>
                    </div>

                    <div class="text-center">
                        <div class="w-10 h-10 rounded-full {{ $currentIndex >= 3 ? 'bg-gold-500 text-emerald-950 ring-4 ring-gold-500/30' : 'bg-emerald-900 text-gray-400' }} flex items-center justify-center font-bold text-sm mx-auto mb-2">
                            <i class="fa-solid fa-circle-check"></i>
                        </div>
                        <span class="text-xs font-bold {{ $currentIndex >= 3 ? 'text-gold-300' : 'text-gray-500' }} block">Served / Delivered</span>
                    </div>
                </div>
            </div>

            <!-- Items summary -->
            <div class="p-4 rounded-xl bg-emerald-950/80 border border-gold-500/20 text-xs text-gray-300 space-y-2">
                <span class="text-[11px] font-bold uppercase tracking-wider text-gold-400 block">Ordered Dishes</span>
                <ul class="divide-y divide-emerald-900/60">
                    @foreach($order->items as $item)
                    <li class="py-2 flex justify-between">
                        <span>{{ $item->quantity }}x {{ $item->item_name }}</span>
                        <span class="font-bold text-white">₹{{ number_format($item->subtotal, 2) }}</span>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
        @elseif($orderNumber)
        <div class="p-8 text-center glass-card rounded-2xl border border-red-500/40 text-red-200 text-xs">
            No order found with reference <strong>#{{ $orderNumber }}</strong>. Please check your order confirmation code.
        </div>
        @endif

    </div>
</div>
@endsection

