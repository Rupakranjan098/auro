@extends('layouts.app')

@section('title', 'Order Receipt #' . $order->order_number . ' | AURA Restaurant')

@section('content')
<div class="py-10 bg-emerald-950/70 border-b border-gold-500/20 text-center">
    <div class="max-w-4xl mx-auto px-4">
        <span class="text-xs uppercase tracking-[0.3em] text-gold-400 font-bold block mb-1">Order Received</span>
        <h1 class="font-serif text-3xl sm:text-4xl font-bold text-white">Live Kitchen Order Receipt</h1>
    </div>
</div>

<div class="py-12 bg-[#041411]">
    <div class="max-w-3xl mx-auto px-4 sm:px-6">
        
        <div class="glass-card rounded-3xl p-6 sm:p-10 border-2 border-gold-500/40 shadow-2xl space-y-7 relative">
            
            <!-- Receipt Header with Brand Logo -->
            <div class="flex flex-col sm:flex-row items-center justify-between pb-6 border-b border-gold-500/20 gap-4 text-center sm:text-left">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('images/aura/logo.png') }}" alt="AURA Restaurant" class="h-12 w-auto object-contain filter drop-shadow">
                    <div>
                        <span class="text-[10px] text-gray-400 uppercase tracking-widest block">{{ \App\Models\Setting::get('restaurant_address', 'Plot 42, Emerald Promenade') }}</span>
                    </div>
                </div>

                <div class="text-right">
                    <span class="text-xs uppercase tracking-wider text-gray-400 block">Live Kitchen State</span>
                    <span id="live-order-badge" class="px-3.5 py-1.5 rounded-full text-xs font-black uppercase tracking-wider inline-flex items-center gap-1.5 {{ $order->order_status === 'pending' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/50' : ($order->order_status === 'preparing' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/50' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/50') }}">
                        <span class="w-2 h-2 rounded-full bg-current animate-ping"></span>
                        <span id="live-order-label">{{ $order->status_label }}</span>
                    </span>
                </div>
            </div>

            <!-- Live Preparation Progress Stepper -->
            <div class="bg-emerald-950/70 p-4 sm:p-5 rounded-2xl border border-emerald-900/80 overflow-x-hidden">
                <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block mb-4 text-center">Live Order Journey</span>
                <div class="flex items-center justify-between text-center relative px-1 sm:px-2">
                    <!-- Progress Line -->
                    <div class="absolute left-4 right-4 sm:left-6 sm:right-6 top-3.5 sm:top-4 h-1 bg-emerald-900 z-0">
                        <div id="progress-bar" class="h-full bg-gold-400 transition-all duration-500" style="width: {{ $order->order_status === 'pending' ? '15%' : ($order->order_status === 'accepted' ? '40%' : ($order->order_status === 'preparing' ? '65%' : ($order->order_status === 'ready' ? '85%' : '100%'))) }};"></div>
                    </div>

                    <!-- Steps -->
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full {{ in_array($order->order_status, ['pending', 'accepted', 'preparing', 'ready', 'served', 'completed']) ? 'bg-gold-500 text-emerald-950 font-bold' : 'bg-emerald-900 text-gray-500' }} flex items-center justify-center text-xs shadow-md">
                            <i class="fa-solid fa-paper-plane text-[9px] sm:text-[10px]"></i>
                        </div>
                        <span class="text-[9px] sm:text-[10px] font-bold text-gray-300 mt-1 whitespace-nowrap">Pending</span>
                    </div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full {{ in_array($order->order_status, ['accepted', 'preparing', 'ready', 'served', 'completed']) ? 'bg-gold-500 text-emerald-950 font-bold' : 'bg-emerald-900 text-gray-500' }} flex items-center justify-center text-xs shadow-md">
                            <i class="fa-solid fa-check text-[9px] sm:text-[10px]"></i>
                        </div>
                        <span class="text-[9px] sm:text-[10px] font-bold text-gray-300 mt-1 whitespace-nowrap">Accepted</span>
                    </div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full {{ in_array($order->order_status, ['preparing', 'ready', 'served', 'completed']) ? 'bg-gold-500 text-emerald-950 font-bold' : 'bg-emerald-900 text-gray-500' }} flex items-center justify-center text-xs shadow-md">
                            <i class="fa-solid fa-fire-burner text-[9px] sm:text-[10px]"></i>
                        </div>
                        <span class="text-[9px] sm:text-[10px] font-bold text-gray-300 mt-1 whitespace-nowrap">Preparing</span>
                    </div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full {{ in_array($order->order_status, ['ready', 'served', 'completed']) ? 'bg-gold-500 text-emerald-950 font-bold' : 'bg-emerald-900 text-gray-500' }} flex items-center justify-center text-xs shadow-md">
                            <i class="fa-solid fa-bell-concierge text-[9px] sm:text-[10px]"></i>
                        </div>
                        <span class="text-[9px] sm:text-[10px] font-bold text-gray-300 mt-1 whitespace-nowrap">Ready</span>
                    </div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-full {{ in_array($order->order_status, ['served', 'completed']) ? 'bg-emerald-500 text-white font-bold' : 'bg-emerald-900 text-gray-500' }} flex items-center justify-center text-xs shadow-md">
                            <i class="fa-solid fa-utensils text-[9px] sm:text-[10px]"></i>
                        </div>
                        <span class="text-[9px] sm:text-[10px] font-bold text-gray-300 mt-1 whitespace-nowrap">Served</span>
                    </div>
                </div>
            </div>

            <!-- Metadata Details -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 text-xs text-gray-300">
                <div>
                    <span class="text-gray-400 block">Order Reference</span>
                    <span class="font-serif text-sm font-bold text-white font-mono">#{{ $order->order_number }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block">Dining Mode</span>
                    <span class="font-bold text-gold-400 uppercase">{{ $order->order_type }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block">Table Station</span>
                    <span class="font-bold text-white">{{ $order->table_number ? "Table {$order->table_number}" : 'Counter Pickup' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block">Placed At</span>
                    <span class="font-bold text-white">{{ $order->created_at->format('M d, h:i A') }}</span>
                </div>
            </div>

            <!-- Items Table -->
            <div class="border border-gold-500/20 rounded-xl overflow-x-auto bg-emerald-950/60">
                <table class="w-full text-left text-xs min-w-[280px]">
                    <thead class="bg-emerald-900/80 text-gold-300 uppercase font-semibold">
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
                            <td class="p-3 pl-4 font-medium text-white">
                                {{ $item->item_name }}
                                @if($item->special_instructions)
                                <span class="text-[10px] text-amber-300/80 block italic">Note: {{ $item->special_instructions }}</span>
                                @endif
                            </td>
                            <td class="p-3 text-center">{{ $item->quantity }}</td>
                            <td class="p-3 text-right font-mono">₹{{ number_format($item->item_price, 2) }}</td>
                            <td class="p-3 pr-4 text-right font-bold text-white font-mono">₹{{ number_format($item->subtotal, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Bill Totals -->
            <div class="space-y-2 text-xs text-gray-300 max-w-xs ml-auto">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span class="font-bold text-white font-mono">₹{{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Restaurant GST (5%)</span>
                    <span class="font-bold text-white font-mono">₹{{ number_format($order->tax_amount, 2) }}</span>
                </div>
                <div class="pt-2 border-t border-gold-500/30 flex justify-between items-baseline text-sm">
                    <span class="font-bold text-white">Grand Total</span>
                    <span class="font-serif text-2xl font-black text-gold-400 font-mono">₹{{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <!-- Unified AI Review Card (Single QR Integration) -->
            <div class="p-5 rounded-2xl bg-gradient-to-r from-emerald-950 via-[#072e25] to-emerald-950 border border-gold-500/40 shadow-xl flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3.5 text-center sm:text-left">
                    <div class="w-11 h-11 rounded-2xl bg-gold-500/20 border border-gold-400/50 flex items-center justify-center text-gold-300 text-lg flex-shrink-0">
                        <i class="fa-solid fa-wand-magic-sparkles"></i>
                    </div>
                    <div>
                        <h4 class="font-serif text-sm font-bold text-white">How was your service at {{ $order->restaurantTable ? 'Table ' . $order->restaurantTable->table_number : 'AURA' }}?</h4>
                        <p class="text-[11px] text-gray-300">Generate a personalized review in 1 click using our AI Review Assistant.</p>
                    </div>
                </div>
                <a href="{{ route('review.page', ['code' => $order->restaurantTable ? $order->restaurantTable->qr_token : 'general']) }}" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-amber-600 to-yellow-600 hover:from-amber-500 hover:to-yellow-500 text-slate-950 font-bold text-xs uppercase tracking-wider shadow-lg flex items-center gap-2 flex-shrink-0 transition transform hover:scale-105">
                    <i class="fa-solid fa-star text-slate-950"></i> Rate &amp; AI Review
                </a>
            </div>

            <!-- Actions: Print, Order More, Track -->
            <div class="pt-4 border-t border-emerald-900/80 flex flex-col sm:flex-row items-center justify-between gap-4">
                <button onclick="window.print()" class="px-6 py-2.5 rounded-full btn-outline-gold text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-print"></i> Print Receipt
                </button>
                <div class="flex items-center gap-3">
                    <a href="{{ route('menu') }}" class="px-6 py-2.5 rounded-full btn-gold text-xs font-bold uppercase tracking-wider flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Order More Dishes
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>

<script>
    // Live Order Status Polling for Customer Screen
    setInterval(async () => {
        try {
            const res = await fetch("{{ route('order.status-check', $order->order_number) }}");
            const data = await res.json();
            
            const badge = document.getElementById('live-order-badge');
            const label = document.getElementById('live-order-label');
            
            if (label && label.textContent !== data.status_label) {
                label.textContent = data.status_label;
                // Reload smoothly to update stepper
                window.location.reload();
            }
        } catch (e) {
            // silent fail
        }
    }, 5000);
</script>
@endsection
