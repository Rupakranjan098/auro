@extends('layouts.app')

@section('title', 'Your Order Cart | AURA Restaurant')

@section('content')
<div class="py-12 bg-emerald-950/70 border-b border-gold-500/20 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold block mb-1">Review Your Selection</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-white">Your Dining Cart</h1>
    </div>
</div>

<div class="py-16 bg-[#041411]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        @if(empty($cart))
        <div class="text-center py-20 glass-card rounded-3xl border border-gold-500/20 max-w-xl mx-auto p-12">
            <div class="w-16 h-16 rounded-full bg-emerald-900 border border-gold-500/40 flex items-center justify-center text-gold-400 text-2xl mx-auto mb-4">
                <i class="fa-solid fa-bag-shopping"></i>
            </div>
            <h3 class="font-serif text-2xl font-bold text-white mb-2">Your Cart is Currently Empty</h3>
            <p class="text-xs text-gray-400 mb-6">Discover our chef's signature kebabs, curries, and fragrant biryanis.</p>
            <a href="{{ route('menu') }}" class="px-8 py-3.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider inline-flex items-center gap-2">
                <i class="fa-solid fa-utensils"></i> Browse Food Menu
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Items Table -->
            <div class="lg:col-span-8 glass-card rounded-2xl border border-gold-500/30 overflow-hidden shadow-2xl">
                <div class="p-6 border-b border-emerald-900/80 flex items-center justify-between">
                    <h3 class="font-serif text-xl font-bold text-white">Selected Delicacies ({{ count($cart) }})</h3>
                    <a href="{{ route('cart.clear') }}" class="text-xs text-red-400 hover:text-red-300 font-semibold flex items-center gap-1">
                        <i class="fa-solid fa-trash-can"></i> Clear Cart
                    </a>
                </div>

                <div class="divide-y divide-emerald-900/60">
                    @foreach($cart as $item)
                    <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-emerald-900 border border-gold-500/30 flex items-center justify-center text-gold-400 text-lg flex-shrink-0">
                                <i class="fa-solid fa-utensils"></i>
                            </div>
                            <div>
                                <h4 class="text-white font-semibold text-sm">{{ $item['name'] }}</h4>
                                <span class="text-xs text-gold-400 font-bold">₹{{ number_format($item['price'], 2) }}</span>
                            </div>
                        </div>

                        <!-- Quantity and Subtotal -->
                        <div class="flex items-center justify-between w-full sm:w-auto gap-6">
                            <div class="flex items-center border border-gold-500/30 rounded-lg overflow-hidden bg-emerald-950">
                                <button onclick="updateCartQty({{ $item['id'] }}, {{ $item['quantity'] - 1 }})" class="px-3 py-1 text-gray-300 hover:text-white hover:bg-emerald-800 transition">
                                    <i class="fa-solid fa-minus text-xs"></i>
                                </button>
                                <span class="px-3 py-1 text-xs font-bold text-white">{{ $item['quantity'] }}</span>
                                <button onclick="updateCartQty({{ $item['id'] }}, {{ $item['quantity'] + 1 }})" class="px-3 py-1 text-gray-300 hover:text-white hover:bg-emerald-800 transition">
                                    <i class="fa-solid fa-plus text-xs"></i>
                                </button>
                            </div>

                            <span class="font-serif text-base font-bold text-white w-20 text-right">
                                ₹{{ number_format($item['price'] * $item['quantity'], 2) }}
                            </span>

                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" value="{{ $item['id'] }}">
                                <button type="submit" class="text-gray-500 hover:text-red-400 transition" title="Remove item">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Order Summary Card -->
            <div class="lg:col-span-4 glass-card rounded-2xl border border-gold-500/30 p-6 shadow-2xl space-y-6">
                <h3 class="font-serif text-xl font-bold text-white pb-3 border-b border-emerald-900/80">Order Summary</h3>
                
                <div class="space-y-3 text-xs text-gray-300">
                    <div class="flex justify-between">
                        <span>Items Subtotal</span>
                        <span class="font-semibold text-white">₹{{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>GST (5%)</span>
                        <span class="font-semibold text-white">₹{{ number_format($taxAmount, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-400">
                        <span>Delivery Fee</span>
                        <span class="italic">Calculated at checkout</span>
                    </div>
                    <div class="pt-3 border-t border-emerald-900/80 flex justify-between items-baseline text-sm">
                        <span class="text-white font-bold">Estimated Total</span>
                        <span class="font-serif text-2xl font-bold text-gold-400">₹{{ number_format($total, 2) }}</span>
                    </div>
                </div>

                <a href="{{ route('checkout') }}" class="w-full py-4 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider block text-center shadow-xl">
                    Proceed To Checkout <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>

                <div class="text-center text-[11px] text-gray-400 flex items-center justify-center gap-2">
                    <i class="fa-solid fa-shield-halved text-gold-400"></i>
                    <span>Secure Checkout with Encrypted Gateways</span>
                </div>
            </div>

        </div>
        @endif
    </div>
</div>

<script>
async function updateCartQty(id, qty) {
    try {
        const response = await fetch("{{ route('cart.update') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ id: id, quantity: qty })
        });
        const data = await response.json();
        if (data.success) {
            window.location.reload();
        }
    } catch (e) {
        alert('Could not update cart quantity.');
    }
}
</script>
@endsection

