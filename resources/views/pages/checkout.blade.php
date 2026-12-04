@extends('layouts.app')

@section('title', 'Complete Your Order | AURA Restaurant')

@section('content')
<div class="py-12 bg-emerald-950/70 border-b border-gold-500/20 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold block mb-1">Fine Dining Checkout</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-white">Order Details & Payment</h1>
    </div>
</div>

<div class="py-16 bg-[#041411]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <form id="order-form" onsubmit="handleOrderSubmit(event)">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left Form: Details & Order Type -->
                <div class="lg:col-span-7 space-y-6">
                    
                    <!-- 1. Customer Information -->
                    <div class="glass-card rounded-2xl border border-gold-500/30 p-6 shadow-xl space-y-4">
                        <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-gold-400 text-emerald-950 text-xs flex items-center justify-center font-bold">1</span>
                            Contact Information
                        </h3>
                        <div>
                            <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Full Name</label>
                            <input type="text" name="customer_name" required placeholder="Lord/Lady Name" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Phone Number (Required for Updates)</label>
                                <input type="tel" name="customer_phone" required placeholder="+91 98765 43210" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Email (For E-Receipt)</label>
                                <input type="email" name="customer_email" placeholder="diner@domain.com" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                            </div>
                        </div>
                    </div>

                    <!-- 2. Order Type Selection -->
                    <div class="glass-card rounded-2xl border border-gold-500/30 p-6 shadow-xl space-y-4">
                        <h3 class="font-serif text-lg font-bold text-white flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-gold-400 text-emerald-950 text-xs flex items-center justify-center font-bold">2</span>
                            Dining / Service Option
                        </h3>

                        <div class="grid grid-cols-3 gap-3">
                            <label class="cursor-pointer border border-gold-500/30 rounded-xl p-3 text-center transition hover:border-gold-400 bg-emerald-950/60 has-[:checked]:bg-emerald-900 has-[:checked]:border-gold-400 has-[:checked]:ring-1 has-[:checked]:ring-gold-400">
                                <input type="radio" name="order_type" value="dine-in" checked onchange="toggleOrderType('dine-in')" class="hidden">
                                <i class="fa-solid fa-champagne-glasses text-gold-400 text-lg mb-1 block"></i>
                                <span class="text-xs font-bold text-white block">Dine-In</span>
                                <span class="text-[10px] text-gray-400">At Restaurant</span>
                            </label>

                            <label class="cursor-pointer border border-gold-500/30 rounded-xl p-3 text-center transition hover:border-gold-400 bg-emerald-950/60 has-[:checked]:bg-emerald-900 has-[:checked]:border-gold-400 has-[:checked]:ring-1 has-[:checked]:ring-gold-400">
                                <input type="radio" name="order_type" value="takeaway" onchange="toggleOrderType('takeaway')" class="hidden">
                                <i class="fa-solid fa-box-archive text-gold-400 text-lg mb-1 block"></i>
                                <span class="text-xs font-bold text-white block">Takeaway</span>
                                <span class="text-[10px] text-gray-400">Self Pickup</span>
                            </label>

                            <label class="cursor-pointer border border-gold-500/30 rounded-xl p-3 text-center transition hover:border-gold-400 bg-emerald-950/60 has-[:checked]:bg-emerald-900 has-[:checked]:border-gold-400 has-[:checked]:ring-1 has-[:checked]:ring-gold-400">
                                <input type="radio" name="order_type" value="delivery" onchange="toggleOrderType('delivery')" class="hidden">
                                <i class="fa-solid fa-motorcycle text-gold-400 text-lg mb-1 block"></i>
                                <span class="text-xs font-bold text-white block">Delivery</span>
                                <span class="text-[10px] text-gray-400">+₹50 Fee</span>
                            </label>
                        </div>

                        <!-- Dine-In Specific: Table Number -->
                        <div id="dinein-field" class="pt-2">
                            <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Table Number</label>
                            <input type="text" name="table_number" placeholder="e.g. Table 4 / Velvet Booth 2" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-gold-400">
                            <span class="text-[11px] text-gray-400 mt-1 block">Found on the brass standee on your table.</span>
                        </div>

                        <!-- Delivery Specific: Address -->
                        <div id="delivery-fields" class="hidden space-y-3 pt-2">
                            <div>
                                <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Delivery Address</label>
                                <textarea name="delivery_address" rows="2" placeholder="House/Flat No, Apartment, Street name" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400"></textarea>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">City</label>
                                    <input type="text" name="delivery_city" value="City Center" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Pincode</label>
                                    <input type="text" name="delivery_pincode" placeholder="110001" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400">
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold uppercase text-gold-300 mb-1">Kitchen / Chef Notes (Optional)</label>
                            <input type="text" name="notes" placeholder="Less spicy, extra mint chutney, cutlery requested..." class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-4 py-2 text-sm text-white focus:outline-none focus:border-gold-400">
                        </div>
                    </div>

                    <!-- 3. Dynamic Payment Gateway Selector -->
                    <div class="glass-card rounded-2xl border border-gold-500/30 p-6 shadow-xl space-y-4">
                        <h3 class="font-serif text-lg font-bold text-white flex items-center justify-between">
                            <span class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-gold-400 text-emerald-950 text-xs flex items-center justify-center font-bold">3</span>
                                Payment Gateway
                            </span>
                            <span class="text-[11px] text-gray-400 flex items-center gap-1">
                                <i class="fa-solid fa-lock text-gold-400"></i> 100% Encrypted
                            </span>
                        </h3>

                        <div class="space-y-3">
                            <!-- Gateways dynamically from DB -->
                            @forelse($activeGateways as $gw)
                            <label class="cursor-pointer flex items-center justify-between p-4 rounded-xl border border-gold-500/30 bg-emerald-950/60 has-[:checked]:bg-emerald-900/90 has-[:checked]:border-gold-400 has-[:checked]:ring-1 has-[:checked]:ring-gold-400 transition">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="{{ $gw->provider }}" {{ $gw->id === $defaultGateway?->id ? 'checked' : '' }} class="accent-gold-500">
                                    <div>
                                        <div class="flex items-center gap-2">
                                            <span class="text-white font-bold text-sm">{{ $gw->name }}</span>
                                            @if($gw->mode === 'test')
                                            <span class="px-2 py-0.5 rounded-full bg-amber-500/20 border border-amber-500/40 text-[10px] text-amber-300 font-bold uppercase tracking-wider">
                                                Test Mode
                                            </span>
                                            @else
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 border border-emerald-500/40 text-[10px] text-emerald-300 font-bold uppercase tracking-wider">
                                                Live
                                            </span>
                                            @endif
                                        </div>
                                        <span class="text-[11px] text-gray-400 block mt-0.5">UPI (GPay, PhonePe, Paytm), Credit & Debit Cards, NetBanking</span>
                                    </div>
                                </div>
                                <div class="text-right text-gold-400 text-lg">
                                    @if($gw->provider === 'razorpay')
                                    <i class="fa-solid fa-bolt"></i>
                                    @elseif($gw->provider === 'stripe')
                                    <i class="fa-brands fa-stripe"></i>
                                    @else
                                    <i class="fa-solid fa-wallet"></i>
                                    @endif
                                </div>
                            </label>
                            @empty
                            <div class="p-3 bg-red-900/40 text-red-200 text-xs rounded-xl border border-red-500">
                                No online gateway configured. Please check admin payment settings.
                            </div>
                            @endforelse

                            <!-- Pay at Counter / COD option -->
                            <label class="cursor-pointer flex items-center justify-between p-4 rounded-xl border border-gold-500/30 bg-emerald-950/60 has-[:checked]:bg-emerald-900/90 has-[:checked]:border-gold-400 has-[:checked]:ring-1 has-[:checked]:ring-gold-400 transition">
                                <div class="flex items-center gap-3">
                                    <input type="radio" name="payment_method" value="cod" class="accent-gold-500">
                                    <div>
                                        <span class="text-white font-bold text-sm">Pay at Table / Cash on Delivery</span>
                                        <span class="text-[11px] text-gray-400 block mt-0.5">Settle with cash or card machine upon serving</span>
                                    </div>
                                </div>
                                <div class="text-right text-gray-400 text-lg">
                                    <i class="fa-solid fa-money-bill-1-wave"></i>
                                </div>
                            </label>
                        </div>
                    </div>

                </div>

                <!-- Right Card: Order Summary & Place Order CTA -->
                <div class="lg:col-span-5 space-y-6">
                    <div class="glass-card rounded-2xl border border-gold-500/30 p-6 shadow-2xl space-y-6 sticky top-28">
                        <h3 class="font-serif text-xl font-bold text-white pb-3 border-b border-emerald-900/80">Order Review</h3>

                        <!-- Items Scroll -->
                        <div class="max-h-56 overflow-y-auto divide-y divide-emerald-900/50 pr-2">
                            @foreach($cart as $item)
                            <div class="py-2.5 flex justify-between items-center text-xs">
                                <div>
                                    <span class="font-bold text-white">{{ $item['quantity'] }}x</span>
                                    <span class="text-gray-300 ml-1">{{ $item['name'] }}</span>
                                </div>
                                <span class="font-semibold text-gold-400">₹{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                            </div>
                            @endforeach
                        </div>

                        <!-- Price Breakdown -->
                        <div class="pt-4 border-t border-emerald-900/80 space-y-2.5 text-xs text-gray-300">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span class="text-white font-semibold">₹{{ number_format($subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>GST (5%)</span>
                                <span class="text-white font-semibold">₹{{ number_format($taxAmount, 2) }}</span>
                            </div>
                            <div class="flex justify-between" id="delivery-fee-row" style="display: none;">
                                <span>Delivery Charges</span>
                                <span class="text-white font-semibold">₹{{ number_format($deliveryFee, 2) }}</span>
                            </div>
                            <div class="pt-3 border-t border-emerald-900/80 flex justify-between items-baseline text-sm">
                                <span class="text-white font-bold">Total Payable</span>
                                <span class="font-serif text-2xl font-bold text-gold-400" id="display-total">
                                    ₹{{ number_format($subtotal + $taxAmount, 2) }}
                                </span>
                            </div>
                        </div>

                        <div id="checkout-err" class="hidden text-xs text-red-200 bg-red-900/60 p-3 rounded-xl border border-red-500"></div>

                        <button type="submit" id="btn-submit-order" class="w-full py-4 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider shadow-2xl">
                            <i class="fa-solid fa-lock mr-2"></i> Proceed To Payment
                        </button>

                        <p class="text-[11px] text-gray-400 text-center leading-relaxed">
                            By placing this order you agree to our dining terms. Orders are confirmed immediately by our kitchen.
                        </p>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

<script>
const baseTotal = {{ $subtotal + $taxAmount }};
const deliveryFee = {{ $deliveryFee }};

function toggleOrderType(type) {
    const dinein = document.getElementById('dinein-field');
    const delivery = document.getElementById('delivery-fields');
    const delRow = document.getElementById('delivery-fee-row');
    const totalEl = document.getElementById('display-total');

    if (type === 'delivery') {
        delivery.classList.remove('hidden');
        dinein.classList.add('hidden');
        delRow.style.display = 'flex';
        totalEl.textContent = '₹' + (baseTotal + deliveryFee).toFixed(2);
    } else if (type === 'takeaway') {
        delivery.classList.add('hidden');
        dinein.classList.add('hidden');
        delRow.style.display = 'none';
        totalEl.textContent = '₹' + baseTotal.toFixed(2);
    } else {
        delivery.classList.add('hidden');
        dinein.classList.remove('hidden');
        delRow.style.display = 'none';
        totalEl.textContent = '₹' + baseTotal.toFixed(2);
    }
}

async function handleOrderSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const btn = document.getElementById('btn-submit-order');
    const errBox = document.getElementById('checkout-err');

    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Initializing Gateway...';
    errBox.classList.add('hidden');

    const formData = new FormData(form);

    try {
        const response = await fetch("{{ route('order.place') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        });

        const data = await response.json();

        if (data.success && data.redirect) {
            window.location.href = data.redirect;
        } else {
            throw new Error(data.message || 'Validation error occurred.');
        }
    } catch (err) {
        errBox.textContent = err.message || 'Unable to place order. Please check inputs.';
        errBox.classList.remove('hidden');
        btn.disabled = false;
        btn.innerHTML = '<i class="fa-solid fa-lock mr-2"></i> Proceed To Payment';
    }
}
</script>
@endsection

