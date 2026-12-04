@extends('admin.layouts.admin')

@section('title', 'Table-Wise Orders & Live Kitchen | AURA Admin')

@section('admin-content')
<div class="space-y-8">

    <!-- Header & Live Polling Status -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white flex items-center gap-3">
                <i class="fa-solid fa-bell-concierge text-gold-400"></i> Table Orders &amp; Live Kitchen
            </h1>
            <p class="text-xs text-gray-400 mt-1">Live table-wise incoming orders, kitchen preparation states, and multi-order table billing.</p>
        </div>
        
        <div class="flex items-center gap-3 flex-wrap">
            <!-- Audio Alert Switch -->
            <button id="sound-toggle" onclick="toggleOrderSound()" class="px-3.5 py-2 rounded-xl bg-emerald-950 border border-gold-500/30 text-gold-300 text-xs font-semibold flex items-center gap-2 hover:bg-emerald-900 transition">
                <i id="sound-icon" class="fa-solid fa-volume-high text-xs"></i>
                <span id="sound-label">Audio Alerts: ON</span>
            </button>

            <!-- Auto-Polling Badge -->
            <div class="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-950 border border-emerald-500/40 text-emerald-300 text-xs font-semibold">
                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                <span>Live Polling: Active</span>
            </div>

            <!-- Standard List View Link -->
            <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-gold-300 border border-gold-500/40 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition">
                <i class="fa-solid fa-list"></i> Full List View
            </a>
        </div>
    </div>

    <!-- Live Statistics Bar -->
    <div class="grid grid-cols-2 sm:grid-cols-5 gap-4">
        <div class="admin-card p-4 rounded-2xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Today Table Orders</span>
            <span class="font-serif text-2xl font-bold text-white mt-1 block" id="stat-total-orders">{{ $totalTableOrdersToday }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-rose-500/40 text-center bg-rose-950/20">
            <span class="text-[10px] uppercase font-bold text-rose-400 tracking-wider block">Pending Kitchen</span>
            <span class="font-serif text-2xl font-bold text-rose-400 mt-1 block" id="stat-pending-orders">{{ $pendingTableOrders }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-amber-500/40 text-center bg-amber-950/20">
            <span class="text-[10px] uppercase font-bold text-amber-400 tracking-wider block">Now Preparing</span>
            <span class="font-serif text-2xl font-bold text-amber-400 mt-1 block" id="stat-preparing-orders">{{ $preparingTableOrders }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-emerald-500/40 text-center bg-emerald-950/20">
            <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Served / Completed</span>
            <span class="font-serif text-2xl font-bold text-emerald-400 mt-1 block">{{ $completedTableOrders }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-gold-500/20 text-center col-span-2 sm:col-span-1">
            <span class="text-[10px] uppercase font-bold text-gold-400 tracking-wider block">Table Sales Today</span>
            <span class="font-serif text-2xl font-bold text-gold-400 mt-1 block">₹{{ number_format($totalTableRevenueToday, 0) }}</span>
        </div>
    </div>

    <!-- Filters Strip -->
    <div class="flex items-center justify-between gap-4 flex-wrap bg-emerald-950/60 p-4 rounded-2xl border border-emerald-900/80">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 no-scrollbar" style="-webkit-overflow-scrolling: touch;">
            <a href="{{ route('admin.orders.table-orders') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase transition {{ !$status && !$filterTable ? 'bg-gold-500 text-emerald-950' : 'bg-emerald-900/60 text-gray-300 hover:text-white' }}">
                All Active Tables
            </a>
            <a href="{{ route('admin.orders.table-orders', ['status' => 'pending']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase transition {{ $status === 'pending' ? 'bg-gold-500 text-emerald-950' : 'bg-emerald-900/60 text-gray-300 hover:text-white' }}">
                Pending Only
            </a>
            <a href="{{ route('admin.orders.table-orders', ['status' => 'preparing']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase transition {{ $status === 'preparing' ? 'bg-gold-500 text-emerald-950' : 'bg-emerald-900/60 text-gray-300 hover:text-white' }}">
                Preparing
            </a>
            <a href="{{ route('admin.orders.table-orders', ['status' => 'ready']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase transition {{ $status === 'ready' ? 'bg-gold-500 text-emerald-950' : 'bg-emerald-900/60 text-gray-300 hover:text-white' }}">
                Ready To Serve
            </a>
        </div>

        <form action="{{ route('admin.orders.table-orders') }}" method="GET" class="flex items-center gap-3">
            <select name="table" onchange="this.form.submit()" class="bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-1.5 text-xs text-white">
                <option value="">Filter by Table...</option>
                @foreach($allTablesList as $tbl)
                <option value="{{ $tbl->table_number }}" {{ $filterTable === $tbl->table_number ? 'selected' : '' }}>
                    Table {{ $tbl->table_number }} ({{ $tbl->name }})
                </option>
                @endforeach
            </select>
            <input type="date" name="date" value="{{ $date }}" onchange="this.form.submit()" class="bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-1.5 text-xs text-white">
        </form>
    </div>

    <!-- Audio Beep Notification element -->
    <audio id="order-audio" preload="auto">
        <source src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" type="audio/mpeg">
    </audio>

    <!-- Table-Wise Orders Section -->
    <div class="space-y-8" id="tables-container">
        @php $hasAnyOrders = false; @endphp
        @foreach($tables as $table)
        @if($table->orders->isNotEmpty() || $filterTable === $table->table_number)
        @php $hasAnyOrders = true; @endphp
        <div class="admin-card rounded-2xl border border-gold-500/30 p-6 shadow-xl relative" id="table-card-{{ $table->id }}">
            
            <!-- Table Header Strip -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-emerald-900/70">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-gold-400 to-gold-600 text-emerald-950 flex flex-col items-center justify-center font-serif font-black shadow-lg">
                        <span class="text-[9px] uppercase tracking-wider font-sans leading-none">TBL</span>
                        <span class="text-xl leading-none mt-0.5">{{ $table->table_number }}</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="font-serif text-xl font-bold text-white">
                                {{ $table->display_name }}
                            </h2>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $table->status === 'occupied' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' }}">
                                {{ $table->status }}
                            </span>
                        </div>
                        <span class="text-xs text-gray-400">{{ $table->seating_area }} • {{ $table->orders->count() }} Total Order(s) Today</span>
                    </div>
                </div>

                <!-- Combined Table Bill Info & Button -->
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Combined Table Bill</span>
                        <span class="font-serif text-xl font-bold text-gold-400">
                            ₹{{ number_format($table->orders->where('order_status', '!=', 'cancelled')->sum('total_amount'), 2) }}
                        </span>
                    </div>
                    <button onclick="viewCombinedTableBill({{ $table->id }})" class="px-4 py-2 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-gold-300 border border-gold-500/40 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition shadow">
                        <i class="fa-solid fa-receipt"></i> Combined Bill
                    </button>
                </div>
            </div>

            <!-- Orders for this Table (Separate Cards for Multiple Orders) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 mt-5">
                @foreach($table->orders as $order)
                <div class="rounded-2xl p-5 border {{ $order->order_status === 'pending' ? 'bg-[#15342c] border-rose-500/60 shadow-rose-950/40 shadow-xl' : ($order->order_status === 'preparing' ? 'bg-[#122e26] border-amber-500/50' : 'bg-emerald-950/70 border-emerald-900/80') }} flex flex-col justify-between transition hover:border-gold-500/50" id="order-box-{{ $order->id }}">
                    
                    <div>
                        <!-- Order Head: Number & Time -->
                        <div class="flex items-center justify-between pb-3 border-b border-emerald-900/60">
                            <div>
                                <span class="font-mono text-xs font-bold text-white block">#{{ $order->order_number }}</span>
                                <span class="text-[10px] text-gray-400">{{ $order->created_at->format('h:i A') }} ({{ $order->created_at->diffForHumans() }})</span>
                            </div>
                            
                            <!-- Status Badge -->
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider status-badge-{{ $order->id }} {{ $order->order_status === 'pending' ? 'bg-rose-500/20 text-rose-300 border border-rose-500/50 animate-pulse' : ($order->order_status === 'preparing' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/50' : ($order->order_status === 'ready' ? 'bg-blue-500/20 text-blue-300 border border-blue-500/50' : 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/50')) }}">
                                {{ $order->status_label }}
                            </span>
                        </div>

                        <!-- Customer Info -->
                        <div class="py-2 text-[11px] text-gray-300 flex items-center justify-between">
                            <span><i class="fa-regular fa-user text-[10px] text-gold-400 mr-1"></i>{{ $order->customer_name }}</span>
                            @if($order->customer_phone && $order->customer_phone !== 'Dine-In Customer')
                            <span><i class="fa-solid fa-phone text-[9px] text-gold-400 mr-1"></i>{{ $order->customer_phone }}</span>
                            @endif
                        </div>

                        <!-- Special Instructions -->
                        @if($order->notes)
                        <div class="mb-3 p-2 rounded-xl bg-emerald-900/50 border border-gold-500/20 text-[11px] text-amber-200">
                            <i class="fa-solid fa-circle-exclamation text-[10px] mr-1"></i> <strong>Chef Note:</strong> {{ $order->notes }}
                        </div>
                        @endif

                        <!-- Ordered Food Items List -->
                        <div class="space-y-1.5 py-2">
                            <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Items Ordered:</span>
                            @foreach($order->items as $item)
                            <div class="flex items-center justify-between text-xs py-1 border-b border-emerald-900/40">
                                <span class="font-semibold text-gray-200">
                                    <span class="w-5 h-5 rounded-md bg-emerald-900 text-gold-400 inline-flex items-center justify-center font-bold text-[10px] mr-1.5">{{ $item->quantity }}×</span>
                                    {{ $item->item_name }}
                                </span>
                                <span class="font-mono text-gray-300">₹{{ number_format($item->subtotal, 2) }}</span>
                            </div>
                            @if($item->special_instructions)
                            <span class="text-[10px] text-amber-300/80 italic block pl-7">- Note: {{ $item->special_instructions }}</span>
                            @endif
                            @endforeach
                        </div>
                    </div>

                    <!-- Order Total & Workflow Actions -->
                    <div class="mt-4 pt-3 border-t border-emerald-900/60 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400 font-medium">Subtotal + GST (5%)</span>
                            <span class="font-serif text-lg font-bold text-gold-400">₹{{ number_format($order->total_amount, 2) }}</span>
                        </div>

                        <!-- Quick Action Buttons -->
                        <div class="grid grid-cols-2 gap-2 text-[10px] font-bold uppercase tracking-wider">
                            @if($order->order_status === 'pending')
                            <button onclick="updateOrderStatus({{ $order->id }}, 'accepted')" class="py-2 rounded-xl btn-gold text-center shadow">
                                <i class="fa-solid fa-check"></i> Accept
                            </button>
                            <button onclick="updateOrderStatus({{ $order->id }}, 'preparing')" class="py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-emerald-950 text-center font-extrabold shadow">
                                <i class="fa-solid fa-fire-burner"></i> Start Prep
                            </button>
                            @elseif($order->order_status === 'accepted')
                            <button onclick="updateOrderStatus({{ $order->id }}, 'preparing')" class="col-span-2 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-emerald-950 text-center font-extrabold shadow">
                                <i class="fa-solid fa-fire-burner mr-1"></i> Start Preparing in Kitchen
                            </button>
                            @elseif($order->order_status === 'preparing')
                            <button onclick="updateOrderStatus({{ $order->id }}, 'ready')" class="col-span-2 py-2 rounded-xl bg-blue-500 hover:bg-blue-400 text-white text-center font-extrabold shadow">
                                <i class="fa-solid fa-bell mr-1"></i> Mark Ready To Serve
                            </button>
                            @elseif($order->order_status === 'ready')
                            <button onclick="updateOrderStatus({{ $order->id }}, 'served')" class="py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-center shadow">
                                <i class="fa-solid fa-utensils mr-1"></i> Served to Table
                            </button>
                            <button onclick="updateOrderStatus({{ $order->id }}, 'completed')" class="py-2 rounded-xl btn-gold text-center shadow">
                                <i class="fa-solid fa-circle-check mr-1"></i> Complete
                            </button>
                            @elseif($order->order_status === 'served')
                            <button onclick="updateOrderStatus({{ $order->id }}, 'completed')" class="col-span-2 py-2 rounded-xl btn-gold text-center shadow">
                                <i class="fa-solid fa-circle-check mr-1"></i> Complete Order
                            </button>
                            @else
                            <span class="col-span-2 py-1.5 text-center text-gray-500 italic">Order {{ ucfirst($order->order_status) }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        @endforeach

        @if(!$hasAnyOrders)
        <div class="py-16 text-center text-gray-400 admin-card rounded-2xl border border-gold-500/20">
            <i class="fa-solid fa-utensils text-4xl text-gold-500/40 mb-3 block"></i>
            <h3 class="text-lg font-serif font-bold text-white mb-1">No Orders For Selected Criteria</h3>
            <p class="text-xs text-gray-400">Incoming table QR scans and kitchen orders will appear here automatically in real time.</p>
        </div>
        @endif
    </div>

</div>

<!-- Modal: Combined Table Bill -->
<div id="table-bill-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-lg w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <div>
                <h3 class="font-serif text-lg font-bold text-white" id="modal-bill-table-name">Combined Table Bill</h3>
                <span class="text-xs text-gray-400" id="modal-bill-order-count"></span>
            </div>
            <button onclick="document.getElementById('table-bill-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div id="modal-bill-content" class="space-y-4 text-xs">
            <!-- Populated via AJAX -->
        </div>

        <div class="pt-3 border-t border-emerald-900/80 flex items-center justify-between">
            <div>
                <span class="text-[10px] uppercase font-bold text-gray-400 block">Grand Total Bill</span>
                <span class="font-serif text-2xl font-black text-gold-400" id="modal-bill-grand-total">₹0.00</span>
            </div>
            <button onclick="window.print()" class="px-5 py-2.5 rounded-xl btn-gold font-bold flex items-center gap-2">
                <i class="fa-solid fa-print"></i> Print Table Bill
            </button>
        </div>
    </div>
</div>

<script>
    let soundEnabled = true;
    let lastKnownOrderId = {{ \App\Models\Order::max('id') ?: 0 }};

    function toggleOrderSound() {
        soundEnabled = !soundEnabled;
        const icon = document.getElementById('sound-icon');
        const label = document.getElementById('sound-label');
        if (soundEnabled) {
            icon.className = 'fa-solid fa-volume-high text-xs';
            label.textContent = 'Audio Alerts: ON';
        } else {
            icon.className = 'fa-solid fa-volume-xmark text-xs';
            label.textContent = 'Audio Alerts: OFF';
        }
    }

    // Live Order Status Update via AJAX
    async function updateOrderStatus(orderId, newStatus) {
        try {
            const response = await fetch(`/admin/orders/${orderId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ order_status: newStatus })
            });

            const data = await response.json();
            if (data.success) {
                // Instantly update badge
                const badge = document.querySelector(`.status-badge-${orderId}`);
                if (badge) {
                    badge.textContent = data.status_label;
                }
                // Refresh order section smoothly
                window.location.reload();
            }
        } catch (err) {
            alert('Unable to update order status. Please try again.');
        }
    }

    // Combined Table Bill View
    async function viewCombinedTableBill(tableId) {
        try {
            const res = await fetch(`/admin/tables/${tableId}/bill`);
            const data = await res.json();

            document.getElementById('modal-bill-table-name').textContent = `Combined Bill – ${data.table_name}`;
            document.getElementById('modal-bill-order-count').textContent = `${data.orders_count} Order(s) combined for today`;
            document.getElementById('modal-bill-grand-total').textContent = `₹${parseFloat(data.grand_total).toFixed(2)}`;

            let html = '';
            data.orders.forEach((ord, idx) => {
                html += `
                    <div class="p-3 rounded-xl bg-emerald-950/80 border border-emerald-900 space-y-2">
                        <div class="flex items-center justify-between pb-1 border-b border-emerald-900">
                            <span class="font-bold text-gold-400">Order #${ord.order_number} (${new Date(ord.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})})</span>
                            <span class="uppercase text-[9px] px-2 py-0.5 rounded-full bg-emerald-900 text-emerald-300 font-bold">${ord.order_status}</span>
                        </div>
                        <div class="space-y-1">
                `;
                ord.items.forEach(it => {
                    html += `
                        <div class="flex justify-between text-gray-300">
                            <span>${it.quantity}× ${it.item_name}</span>
                            <span class="font-mono">₹${parseFloat(it.subtotal).toFixed(2)}</span>
                        </div>
                    `;
                });
                html += `
                        </div>
                        <div class="pt-1 border-t border-emerald-900/60 flex justify-between text-white font-bold">
                            <span>Order Total</span>
                            <span>₹${parseFloat(ord.total_amount).toFixed(2)}</span>
                        </div>
                    </div>
                `;
            });

            document.getElementById('modal-bill-content').innerHTML = html;
            document.getElementById('table-bill-modal').classList.remove('hidden');
        } catch (err) {
            alert('Failed to fetch table bill details.');
        }
    }

    // Live Automatic Polling (Every 6 seconds)
    setInterval(async () => {
        try {
            const res = await fetch(`/admin/orders/live?last_id=${lastKnownOrderId}`);
            const data = await res.json();

            if (data.has_new) {
                // Play audio alert
                if (soundEnabled) {
                    const audio = document.getElementById('order-audio');
                    if (audio) {
                        audio.play().catch(() => {});
                    }
                }

                // Show notification badge and auto-reload to display new card
                lastKnownOrderId = data.latest_id;
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            }

            // Update stats
            if (document.getElementById('stat-pending-orders')) {
                document.getElementById('stat-pending-orders').textContent = data.pending_count;
            }
            if (document.getElementById('stat-preparing-orders')) {
                document.getElementById('stat-preparing-orders').textContent = data.preparing_count;
            }
        } catch (e) {
            // silent fail on network blip
        }
    }, 6000);
</script>
@endsection

