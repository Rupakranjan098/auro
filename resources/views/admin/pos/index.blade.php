@extends('admin.layouts.admin')

@section('title', 'POS Terminal')
@section('page-title', 'Point of Sale (POS)')
@section('page-subtitle', 'Fast counter billing, table-side ordering, and instant receipt printing.')

@section('admin-content')
<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

    <!-- Left / Center: Menu & Category Browser (7 cols on XL) -->
    <div class="xl:col-span-7 space-y-5">
        <!-- Search & Category Pills -->
        <div class="admin-card rounded-2xl p-4 space-y-4">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gold-400 text-sm"></i>
                <input type="text" id="pos-search" placeholder="Search dishes, drinks, or desserts..."
                       class="w-full pl-11 pr-4 py-3 rounded-xl dark:bg-emerald-950/80 bg-gray-50 border dark:border-emerald-800/70 border-gray-200 text-sm focus:outline-none focus:border-gold-400">
            </div>

            <div class="flex flex-wrap gap-2" id="pos-category-pills">
                <button type="button" data-category="all"
                        class="pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-bold bg-gold-500 text-emerald-950 shadow transition">
                    All Items
                </button>
                @foreach($categories as $category)
                    <button type="button" data-category="cat-{{ $category->id }}"
                            class="pos-cat-btn px-3.5 py-1.5 rounded-full text-xs font-semibold dark:bg-emerald-900/60 bg-gray-100 dark:text-gray-200 text-gray-700 hover:bg-gold-500/20 transition">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Dish Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5" id="pos-menu-grid">
            @foreach($categories as $category)
                @foreach($category->menuItems as $item)
                    <button type="button"
                            onclick="addToCart({{ $item->id }}, @js($item->name), {{ (float) $item->price }})"
                            data-category="cat-{{ $category->id }}"
                            data-name="{{ strtolower($item->name) }}"
                            class="pos-dish-card admin-card rounded-2xl p-3.5 text-left hover:border-gold-400 transition group flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="w-3 h-3 rounded-sm border flex items-center justify-center {{ $item->is_vegetarian ? 'border-emerald-500' : 'border-red-500' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $item->is_vegetarian ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                </span>
                                <span class="text-[10px] font-semibold uppercase tracking-wider text-gold-400/90">{{ $category->name }}</span>
                            </div>
                            <h3 class="font-bold text-sm dark:text-white text-gray-900 group-hover:text-gold-400 transition line-clamp-2">
                                {{ $item->name }}
                            </h3>
                        </div>
                        <div class="mt-3 pt-2.5 border-t dark:border-emerald-900/60 border-gray-100 flex items-center justify-between">
                            <span class="font-extrabold text-sm text-gold-400">₹{{ number_format((float) $item->price, 2) }}</span>
                            <span class="w-7 h-7 rounded-lg bg-gold-500/15 text-gold-400 group-hover:bg-gold-500 group-hover:text-emerald-950 flex items-center justify-center text-xs transition">
                                <i class="fa-solid fa-plus"></i>
                            </span>
                        </div>
                    </button>
                @endforeach
            @endforeach
        </div>
    </div>

    <!-- Right: Active Billing Cart (5 cols on XL) -->
    <div class="xl:col-span-5 space-y-5 xl:sticky xl:top-24">
        <div class="admin-card rounded-2xl p-5 space-y-4">
            <div class="flex items-center justify-between border-b dark:border-emerald-900/70 border-gray-200 pb-3">
                <h2 class="font-serif text-lg font-bold dark:text-white text-gray-900 flex items-center gap-2">
                    <i class="fa-solid fa-receipt text-gold-400"></i> Current Bill
                </h2>
                <button type="button" onclick="clearCart()" class="text-xs font-semibold text-red-400 hover:text-red-300 transition">
                    <i class="fa-solid fa-trash-can mr-1"></i> Clear
                </button>
            </div>

            <!-- Order Type Selector -->
            <div class="grid grid-cols-3 gap-2">
                <button type="button" onclick="setOrderType('dine-in')" id="btn-type-dine-in"
                        class="order-type-btn py-2 rounded-xl text-xs font-bold bg-gold-500 text-emerald-950 shadow transition">
                    <i class="fa-solid fa-utensils mr-1"></i> Dine-In
                </button>
                <button type="button" onclick="setOrderType('takeaway')" id="btn-type-takeaway"
                        class="order-type-btn py-2 rounded-xl text-xs font-semibold dark:bg-emerald-900/60 bg-gray-100 dark:text-gray-200 text-gray-700 transition">
                    <i class="fa-solid fa-bag-shopping mr-1"></i> Takeaway
                </button>
                <button type="button" onclick="setOrderType('delivery')" id="btn-type-delivery"
                        class="order-type-btn py-2 rounded-xl text-xs font-semibold dark:bg-emerald-900/60 bg-gray-100 dark:text-gray-200 text-gray-700 transition">
                    <i class="fa-solid fa-motorcycle mr-1"></i> Delivery
                </button>
            </div>

            <!-- Table Selector (for Dine-In) -->
            <div id="pos-table-wrapper">
                <label class="block text-[11px] font-bold uppercase tracking-wider text-gold-400 mb-1">Select Table</label>
                <select id="pos-table-id" class="w-full px-3.5 py-2.5 rounded-xl dark:bg-emerald-950 bg-gray-50 border dark:border-emerald-800 border-gray-200 text-xs font-semibold focus:outline-none focus:border-gold-400">
                    <option value="">-- Choose Table --</option>
                    @foreach($tables as $table)
                        <option value="{{ $table->id }}">
                            Table {{ $table->table_number }} ({{ $table->seating_area }}) - {{ ucfirst($table->status) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Guest Info -->
            <div class="grid grid-cols-2 gap-2.5">
                <input type="text" id="pos-customer-name" placeholder="Guest Name (Optional)"
                       class="px-3 py-2 rounded-xl dark:bg-emerald-950 bg-gray-50 border dark:border-emerald-800 border-gray-200 text-xs focus:outline-none focus:border-gold-400">
                <input type="text" id="pos-customer-phone" placeholder="Phone (Optional)"
                       class="px-3 py-2 rounded-xl dark:bg-emerald-950 bg-gray-50 border dark:border-emerald-800 border-gray-200 text-xs focus:outline-none focus:border-gold-400">
            </div>

            <!-- Cart Items List -->
            <div id="pos-cart-items" class="space-y-2.5 max-h-64 overflow-y-auto pr-1">
                <div class="text-center py-8 text-xs text-gray-400">
                    <i class="fa-solid fa-cart-plus text-2xl mb-2 block text-gold-400/50"></i>
                    Click any dish on the left to add it to the bill.
                </div>
            </div>

            <!-- Totals & Discount -->
            <div class="border-t dark:border-emerald-900/70 border-gray-200 pt-3 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-gray-400">Subtotal</span>
                    <span class="font-bold" id="pos-subtotal">₹0.00</span>
                </div>
                <div class="flex items-center justify-between gap-2">
                    <span class="text-gray-400">Discount (₹)</span>
                    <input type="number" id="pos-discount" value="0" min="0" step="1" oninput="renderCart()"
                           class="w-24 text-right px-2.5 py-1 rounded-lg dark:bg-emerald-950 bg-gray-50 border dark:border-emerald-800 border-gray-200 text-xs font-bold focus:outline-none focus:border-gold-400">
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-400">GST (5%)</span>
                    <span class="font-bold" id="pos-tax">₹0.00</span>
                </div>
                <div class="flex justify-between text-base font-extrabold pt-2 border-t dark:border-emerald-900/70 border-gray-200">
                    <span class="dark:text-white text-gray-900">Grand Total</span>
                    <span class="text-gold-400" id="pos-total">₹0.00</span>
                </div>
            </div>

            <!-- Payment Method -->
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-gold-400 mb-1.5">Payment Method</label>
                <div class="grid grid-cols-4 gap-2">
                    <button type="button" onclick="setPaymentMethod('cash')" id="btn-pay-cash"
                            class="pay-method-btn py-2 rounded-xl text-[11px] font-bold bg-emerald-600 text-white shadow transition">
                        Cash
                    </button>
                    <button type="button" onclick="setPaymentMethod('upi')" id="btn-pay-upi"
                            class="pay-method-btn py-2 rounded-xl text-[11px] font-semibold dark:bg-emerald-900/60 bg-gray-100 dark:text-gray-200 text-gray-700 transition">
                        UPI / QR
                    </button>
                    <button type="button" onclick="setPaymentMethod('card')" id="btn-pay-card"
                            class="pay-method-btn py-2 rounded-xl text-[11px] font-semibold dark:bg-emerald-900/60 bg-gray-100 dark:text-gray-200 text-gray-700 transition">
                        Card
                    </button>
                    <button type="button" onclick="setPaymentMethod('pending')" id="btn-pay-pending"
                            class="pay-method-btn py-2 rounded-xl text-[11px] font-semibold dark:bg-emerald-900/60 bg-gray-100 dark:text-gray-200 text-gray-700 transition">
                        Pay Later
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="button" id="pos-submit-btn" onclick="submitPosOrder()"
                    class="w-full py-3.5 rounded-xl bg-gradient-to-r from-gold-500 to-amber-500 hover:from-gold-400 hover:to-amber-400 text-emerald-950 font-extrabold text-xs uppercase tracking-wider shadow-lg transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-check-circle"></i> Complete Order &amp; Print Receipt
            </button>

            <!-- Success Banner -->
            <div id="pos-success-box" class="hidden p-3.5 rounded-xl bg-emerald-900/50 border border-emerald-500/60 text-xs space-y-2">
                <div class="font-bold text-emerald-300 flex items-center gap-2">
                    <i class="fa-solid fa-circle-check"></i>
                    <span id="pos-success-msg">Order created!</span>
                </div>
                <a id="pos-receipt-link" href="#" target="_blank"
                   class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-gold-500 text-emerald-950 font-bold text-xs hover:bg-gold-400 transition">
                    <i class="fa-solid fa-print"></i> Print Thermal Receipt
                </a>
            </div>
        </div>

        <!-- Recent POS Orders -->
        <div class="admin-card rounded-2xl p-4">
            <h3 class="text-xs font-bold uppercase tracking-wider text-gold-400 mb-3">Recent Orders</h3>
            <div class="space-y-2 max-h-48 overflow-y-auto">
                @forelse($recentOrders as $recent)
                    <div class="flex items-center justify-between text-xs py-1.5 border-b dark:border-emerald-900/50 border-gray-100 last:border-0">
                        <div>
                            <span class="font-bold dark:text-white text-gray-900">{{ $recent->order_number }}</span>
                            <span class="text-[11px] text-gray-400 ml-1">({{ ucfirst(str_replace('_', ' ', $recent->order_type)) }})</span>
                        </div>
                        <div class="flex items-center gap-2.5">
                            <span class="font-bold text-gold-400">₹{{ number_format((float) $recent->total_amount, 2) }}</span>
                            <a href="{{ route('admin.pos.receipt', $recent->id) }}" target="_blank"
                               class="px-2 py-1 rounded bg-emerald-900/70 text-gold-300 hover:bg-gold-500 hover:text-emerald-950 transition" title="Print Receipt">
                                <i class="fa-solid fa-print text-[10px]"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400">No recent orders yet.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('admin-scripts')
<script>
    let posCart = [];
    let posOrderType = 'dine-in';
    let posPaymentMethod = 'cash';

    // Category filter
    document.querySelectorAll('.pos-cat-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.pos-cat-btn').forEach(b => {
                b.classList.remove('bg-gold-500', 'text-emerald-950', 'font-bold', 'shadow');
                b.classList.add('dark:bg-emerald-900/60', 'bg-gray-100', 'dark:text-gray-200', 'text-gray-700');
            });
            btn.classList.add('bg-gold-500', 'text-emerald-950', 'font-bold', 'shadow');
            btn.classList.remove('dark:bg-emerald-900/60', 'bg-gray-100', 'dark:text-gray-200', 'text-gray-700');

            filterDishes();
        });
    });

    document.getElementById('pos-search').addEventListener('input', filterDishes);

    function filterDishes() {
        const activeCatBtn = document.querySelector('.pos-cat-btn.bg-gold-500');
        const selectedCat = activeCatBtn ? activeCatBtn.dataset.category : 'all';
        const query = document.getElementById('pos-search').value.trim().toLowerCase();

        document.querySelectorAll('.pos-dish-card').forEach(card => {
            const matchCat = selectedCat === 'all' || card.dataset.category === selectedCat;
            const matchSearch = !query || card.dataset.name.includes(query);
            card.style.display = (matchCat && matchSearch) ? '' : 'none';
        });
    }

    function setOrderType(type) {
        posOrderType = type;
        document.querySelectorAll('.order-type-btn').forEach(btn => {
            btn.classList.remove('bg-gold-500', 'text-emerald-950', 'font-bold', 'shadow');
            btn.classList.add('dark:bg-emerald-900/60', 'bg-gray-100', 'dark:text-gray-200', 'text-gray-700');
        });
        const activeBtn = document.getElementById('btn-type-' + type);
        activeBtn.classList.add('bg-gold-500', 'text-emerald-950', 'font-bold', 'shadow');
        activeBtn.classList.remove('dark:bg-emerald-900/60', 'bg-gray-100', 'dark:text-gray-200', 'text-gray-700');

        document.getElementById('pos-table-wrapper').style.display = (type === 'dine-in') ? '' : 'none';
    }

    function setPaymentMethod(method) {
        posPaymentMethod = method;
        document.querySelectorAll('.pay-method-btn').forEach(btn => {
            btn.classList.remove('bg-emerald-600', 'text-white', 'font-bold', 'shadow');
            btn.classList.add('dark:bg-emerald-900/60', 'bg-gray-100', 'dark:text-gray-200', 'text-gray-700');
        });
        const activeBtn = document.getElementById('btn-pay-' + method);
        activeBtn.classList.add('bg-emerald-600', 'text-white', 'font-bold', 'shadow');
        activeBtn.classList.remove('dark:bg-emerald-900/60', 'bg-gray-100', 'dark:text-gray-200', 'text-gray-700');
    }

    function addToCart(id, name, price) {
        const existing = posCart.find(item => item.id === id);
        if (existing) {
            existing.quantity += 1;
        } else {
            posCart.push({ id, name, price: parseFloat(price), quantity: 1 });
        }
        renderCart();
    }

    function updateQty(id, delta) {
        const item = posCart.find(i => i.id === id);
        if (!item) return;
        item.quantity += delta;
        if (item.quantity <= 0) {
            posCart = posCart.filter(i => i.id !== id);
        }
        renderCart();
    }

    function clearCart() {
        posCart = [];
        document.getElementById('pos-discount').value = 0;
        renderCart();
    }

    function renderCart() {
        const container = document.getElementById('pos-cart-items');
        if (posCart.length === 0) {
            container.innerHTML = `
                <div class="text-center py-8 text-xs text-gray-400">
                    <i class="fa-solid fa-cart-plus text-2xl mb-2 block text-gold-400/50"></i>
                    Click any dish on the left to add it to the bill.
                </div>`;
        } else {
            container.innerHTML = posCart.map(item => `
                <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl dark:bg-emerald-950/70 bg-gray-50 border dark:border-emerald-900/60 border-gray-200 text-xs">
                    <div class="min-w-0 flex-1">
                        <div class="font-bold dark:text-white text-gray-900 truncate">${item.name}</div>
                        <div class="text-[11px] text-gray-400">₹${item.price.toFixed(2)} each</div>
                    </div>
                    <div class="flex items-center gap-1.5">
                        <button type="button" onclick="updateQty(${item.id}, -1)" class="w-6 h-6 rounded-lg dark:bg-emerald-900 bg-gray-200 font-bold hover:bg-red-500 hover:text-white transition">-</button>
                        <span class="w-6 text-center font-bold">${item.quantity}</span>
                        <button type="button" onclick="updateQty(${item.id}, 1)" class="w-6 h-6 rounded-lg dark:bg-emerald-900 bg-gray-200 font-bold hover:bg-emerald-500 hover:text-white transition">+</button>
                    </div>
                    <div class="w-16 text-right font-bold text-gold-400">
                        ₹${(item.price * item.quantity).toFixed(2)}
                    </div>
                </div>
            `).join('');
        }

        const subtotal = posCart.reduce((sum, i) => sum + (i.price * i.quantity), 0);
        const discount = Math.min(Math.max(0, parseFloat(document.getElementById('pos-discount').value) || 0), subtotal);
        const taxable = Math.max(0, subtotal - discount);
        const tax = taxable * 0.05;
        const total = taxable + tax;

        document.getElementById('pos-subtotal').textContent = '₹' + subtotal.toFixed(2);
        document.getElementById('pos-tax').textContent = '₹' + tax.toFixed(2);
        document.getElementById('pos-total').textContent = '₹' + total.toFixed(2);
    }

    async function submitPosOrder() {
        if (posCart.length === 0) {
            alert('Please add at least one item to the bill.');
            return;
        }

        const tableId = document.getElementById('pos-table-id').value;
        if (posOrderType === 'dine-in' && !tableId) {
            alert('Please select a table for Dine-In orders.');
            return;
        }

        const btn = document.getElementById('pos-submit-btn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Processing...';

        try {
            const response = await fetch('{{ route('admin.pos.store') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: JSON.stringify({
                    order_type: posOrderType,
                    restaurant_table_id: posOrderType === 'dine-in' ? tableId : null,
                    customer_name: document.getElementById('pos-customer-name').value.trim() || null,
                    customer_phone: document.getElementById('pos-customer-phone').value.trim() || null,
                    payment_method: posPaymentMethod,
                    discount_amount: parseFloat(document.getElementById('pos-discount').value) || 0,
                    items: posCart.map(i => ({ id: i.id, quantity: i.quantity })),
                }),
            });

            const data = await response.json();
            if (!response.ok || !data.success) {
                alert(data.message || 'Could not create order.');
                return;
            }

            document.getElementById('pos-success-msg').textContent = data.message;
            document.getElementById('pos-receipt-link').href = data.order.receipt_url;
            document.getElementById('pos-success-box').classList.remove('hidden');

            clearCart();
            document.getElementById('pos-customer-name').value = '';
            document.getElementById('pos-customer-phone').value = '';
        } catch (err) {
            alert('Network error while creating POS order.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-check-circle"></i> Complete Order &amp; Print Receipt';
        }
    }
</script>
@endsection
