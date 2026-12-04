@extends('layouts.app')

@section('title', 'Our Culinary Menu | AURA Restaurant & Royal Lounge')

@section('content')
<!-- Hero Header & Table Station Banner -->
<div class="pt-8 pb-12 bg-gradient-to-b from-[#020e0b] via-[#041a14] to-[#020e0b] border-b border-gold-500/20 text-center relative overflow-hidden">
    <!-- Ambient Golden Lighting Glows -->
    <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-[700px] h-[350px] bg-gradient-to-b from-gold-500/10 via-emerald-600/10 to-transparent blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <!-- Table Detection Banner (Active when scanned via table QR) -->
        @if(isset($activeTable) && $activeTable)
        <div class="mb-8 max-w-4xl mx-auto p-4 sm:p-5 rounded-3xl bg-gradient-to-r from-[#06261f] via-[#093d32] to-[#06261f] border-2 border-[#d4af37] text-white shadow-2xl flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4 text-left">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 via-gold-500 to-yellow-600 text-[#041411] flex flex-col items-center justify-center font-serif font-black shadow-lg flex-shrink-0">
                    <span class="text-[9px] uppercase tracking-wider font-sans font-extrabold leading-none">TABLE</span>
                    <span class="text-2xl leading-none mt-0.5">{{ $activeTable->table_number }}</span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="font-serif text-lg sm:text-xl font-bold text-gold-300">
                            You are ordering from Table {{ $activeTable->table_number }}
                        </h2>
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                    </div>
                    <p class="text-xs text-gray-300 mt-0.5 font-medium">
                        {{ $activeTable->name ?? $activeTable->seating_area }} &bull; Direct Contactless Kitchen Ordering
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-wrap">
                @if(isset($tableOrders) && $tableOrders->isNotEmpty())
                <button onclick="toggleTableOrdersModal()" class="px-4 py-2.5 rounded-full bg-black/50 hover:bg-black/70 border border-gold-400/60 text-gold-300 text-xs font-bold uppercase tracking-wider flex items-center gap-2 transition shadow">
                    <i class="fa-solid fa-clock-rotate-left"></i> Table Orders ({{ $tableOrders->count() }})
                </button>
                @endif
                <button onclick="openAiReviewModal()" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-400 hover:to-yellow-400 text-slate-950 font-extrabold text-xs uppercase tracking-wider flex items-center gap-1.5 shadow-lg border border-yellow-300 transition transform hover:scale-105">
                    <i class="fa-solid fa-wand-magic-sparkles"></i> ⭐ AI Review &amp; Feedback
                </button>
                <span class="text-[11px] px-3.5 py-2 rounded-full bg-emerald-950/90 border border-emerald-500/50 text-emerald-300 font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-lock text-[10px]"></i> Table Verified
                </span>
            </div>
        </div>
        @endif

        <!-- Editorial Crown & Subheading -->
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#072e25]/90 border border-gold-500/40 text-gold-400 text-xs font-bold uppercase tracking-[0.25em] shadow-inner mb-3">
            <span>✦</span> Curated Gastronomy &bull; Fine Awadhi Dining <span>✦</span>
        </div>

        <h1 class="font-serif text-4xl sm:text-6xl font-extrabold text-white mb-3 tracking-tight drop-shadow-md">
            Our Culinary Menu
        </h1>

        <p class="text-xs font-serif italic text-gold-300 tracking-widest uppercase mb-2">
            Digital QR Menu &amp; Table Ordering
        </p>

        <p class="text-gray-300 text-sm max-w-2xl mx-auto font-normal leading-relaxed">
            From earthen tandoor grills and slow-simmered Awadhi gravies to wok-tossed specialties, fragrant dum biryanis, and artisanal elixirs.
        </p>

        <!-- Search and Filter Bar -->
        <div class="max-w-2xl mx-auto mt-8 flex flex-col sm:flex-row items-center gap-3">
            <form action="{{ route('menu', ['token' => request()->route('token')]) }}" method="GET" class="relative flex-grow w-full">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Search biryani, paneer tikka, hakka noodles, butter chicken..." class="w-full bg-[#031511]/95 border border-gold-500/40 rounded-full px-5 py-3 pl-11 text-sm text-white placeholder-gray-400 focus:outline-none focus:border-gold-400 focus:ring-2 focus:ring-gold-400/30 shadow-inner transition">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-gold-400 text-sm"></i>
                @if(request('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                @if(request('type'))
                <input type="hidden" name="type" value="{{ request('type') }}">
                @endif
            </form>

            <!-- Dietary Quick Filter -->
            <div class="flex items-center justify-center gap-2 flex-shrink-0 w-full sm:w-auto">
                <a href="{{ route('menu', array_merge(['token' => request()->route('token')], request()->except('type'), ['type' => 'veg'])) }}" class="flex-1 sm:flex-none px-4 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider {{ request('type') === 'veg' ? 'bg-emerald-600 text-white shadow-lg ring-2 ring-emerald-400' : 'bg-[#031511]/90 text-emerald-400 border border-emerald-500/40 hover:bg-emerald-950/60' }} transition flex items-center justify-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shadow-sm shadow-emerald-400"></span> Veg Only
                </a>
                <a href="{{ route('menu', array_merge(['token' => request()->route('token')], request()->except('type'), ['type' => 'non-veg'])) }}" class="flex-1 sm:flex-none px-4 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider {{ request('type') === 'non-veg' ? 'bg-rose-700 text-white shadow-lg ring-2 ring-rose-400' : 'bg-[#031511]/90 text-rose-400 border border-rose-500/40 hover:bg-rose-950/60' }} transition flex items-center justify-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-rose-400 shadow-sm shadow-rose-400"></span> Non-Veg
                </a>
                @if(request('type') || request('q') || request('category'))
                <a href="{{ route('menu', ['token' => request()->route('token')]) }}" class="w-10 h-10 rounded-full bg-[#031511]/90 border border-gold-500/40 text-gray-300 hover:text-gold-400 hover:border-gold-400 flex items-center justify-center transition flex-shrink-0" title="Reset Filters">
                    <i class="fa-solid fa-rotate-left text-xs"></i>
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Sticky Category Navigation Bar with Luxury Icons -->
<div class="sticky top-0 sm:top-20 z-30 bg-[#020e0b]/95 backdrop-blur-xl border-y border-gold-500/20 py-2.5 sm:py-3 shadow-2xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1 scroll-smooth" style="-webkit-overflow-scrolling: touch; scroll-snap-type: x proximity;">
            <a href="{{ route('menu', array_merge(['token' => request()->route('token')], request()->except('category'))) }}" class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider whitespace-nowrap transition-all duration-200 flex items-center gap-2 {{ !request('category') ? 'bg-gradient-to-r from-amber-400 via-gold-500 to-yellow-500 text-slate-950 font-black shadow-lg shadow-gold-500/20 scale-105' : 'bg-[#041913] text-gray-300 border border-gold-500/25 hover:border-gold-400 hover:text-white' }}">
                <span>✦</span> All Delicacies
            </a>
            @php
                $catIcons = [
                    'starters' => '🥟',
                    'tandoor-grills' => '🔥',
                    'curries' => '🍲',
                    'biryani-rice' => '🍚',
                    'breads' => '🫓',
                    'desserts' => '🍨',
                    'beverages' => '🍸',
                    'chinese-wok-specialities' => '🥢',
                ];
            @endphp
            @foreach($categories as $cat)
            <a href="{{ route('menu', array_merge(['token' => request()->route('token')], request()->query(), ['category' => $cat->slug])) }}" class="px-5 py-2.5 rounded-full text-xs font-bold uppercase tracking-wider whitespace-nowrap transition-all duration-200 flex items-center gap-2 {{ request('category') === $cat->slug ? 'bg-gradient-to-r from-amber-400 via-gold-500 to-yellow-500 text-slate-950 font-black shadow-lg shadow-gold-500/20 scale-105' : 'bg-[#041913] text-gray-300 border border-gold-500/25 hover:border-gold-400 hover:text-white' }}">
                <span>{{ $catIcons[$cat->slug] ?? '🍽️' }}</span> {{ $cat->name }}
            </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Menu Items Grid with Stunning Food Photography -->
<div class="py-14 bg-[#020b08] pb-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($menuItems->isEmpty())
        <div class="text-center py-20 text-gray-400 glass-card rounded-3xl max-w-md mx-auto p-8 border border-gold-500/30">
            <i class="fa-solid fa-utensils text-4xl text-gold-500/40 mb-3 block"></i>
            <h3 class="text-xl font-serif font-bold text-white mb-1">No delicacies found</h3>
            <p class="text-xs text-gray-400 mb-4">Try clearing your search query or dietary filters.</p>
            <a href="{{ route('menu', ['token' => request()->route('token')]) }}" class="inline-block px-6 py-2.5 rounded-full btn-outline-gold text-xs font-bold uppercase">Reset All Filters</a>
        </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6 lg:gap-8">
            @foreach($menuItems as $dish)
            <div class="group rounded-2xl sm:rounded-[28px] overflow-hidden transition-all duration-300 hover:-translate-y-2 flex flex-col justify-between shadow-xl hover:shadow-2xl hover:shadow-gold-500/10 bg-gradient-to-b from-[#06241c] via-[#041a14] to-[#020e0b] border border-gold-500/25 hover:border-gold-400/70" id="dish-card-{{ $dish->id }}">
                <div>
                    <!-- Dish Photography Container (Generous 16:10 aspect ratio with smooth hover zoom) -->
                    <div class="relative h-52 sm:h-64 w-full overflow-hidden bg-[#020c09]">
                        @php
                            $dishImg = $dish->image ? asset($dish->image) : asset('images/dishes/truffle-malai-paneer-tikka.jpg');
                        @endphp
                        <img src="{{ $dishImg }}" alt="{{ $dish->name }}" onerror="this.onerror=null; this.src='{{ asset('images/dishes/truffle-malai-paneer-tikka.jpg') }}';" class="w-full h-full object-cover object-center group-hover:scale-108 transition-transform duration-700 ease-out">
                        
                        <!-- Top Vignette & Bottom Shadow Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-[#041a14] via-transparent to-black/60 pointer-events-none"></div>
                        
                        <!-- Floating Badges Overlay (Top Bar) -->
                        <div class="absolute top-3.5 left-3.5 right-3.5 flex items-center justify-between pointer-events-none z-10">
                            <!-- Dietary FSSAI Square Symbol Badge -->
                            <div class="px-2.5 py-1 rounded-full bg-black/75 backdrop-blur-md border border-white/20 flex items-center gap-1.5 shadow-lg">
                                @if($dish->dietary_type === 'veg' || $dish->dietary_type === 'vegan')
                                <span class="w-3.5 h-3.5 rounded-[3px] border-2 border-emerald-500 flex items-center justify-center bg-black/60">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-sm shadow-emerald-400"></span>
                                </span>
                                <span class="text-[10px] font-black text-emerald-400 uppercase tracking-wider">Veg</span>
                                @else
                                <span class="w-3.5 h-3.5 rounded-[3px] border-2 border-rose-500 flex items-center justify-center bg-black/60">
                                    <span class="w-0 h-0 border-x-[3px] border-x-transparent border-b-[5px] border-b-rose-500"></span>
                                </span>
                                <span class="text-[10px] font-black text-rose-400 uppercase tracking-wider">Non-Veg</span>
                                @endif
                            </div>

                            <!-- Spice & Chef Special Badges -->
                            <div class="flex items-center gap-1.5">
                                @if($dish->is_spicy)
                                <span class="w-7 h-7 rounded-full bg-black/80 backdrop-blur-md border border-rose-500/50 text-rose-400 flex items-center justify-center text-xs shadow-md" title="Spicy Gourmet Recipe">
                                    <i class="fa-solid fa-pepper-hot"></i>
                                </span>
                                @endif
                                @if($dish->is_chef_special)
                                <span class="px-3 py-1 rounded-full bg-gradient-to-r from-amber-400 via-gold-500 to-yellow-600 text-slate-950 text-[10px] font-black uppercase tracking-wider shadow-lg flex items-center gap-1">
                                    <i class="fa-solid fa-crown text-[9px]"></i> Chef Special
                                </span>
                                @endif
                            </div>
                        </div>

                        <!-- Category Tag at Bottom of Image -->
                        <div class="absolute bottom-3 left-3.5 z-10">
                            <span class="px-3 py-1 rounded-full bg-black/80 backdrop-blur-md border border-gold-500/40 text-[10px] font-bold text-gold-300 uppercase tracking-widest shadow-md">
                                {{ $dish->category?->name ?? 'Culinary Special' }}
                            </span>
                        </div>
                    </div>

                    <!-- Dish Typography Details -->
                    <div class="p-4 sm:p-6 pb-2 sm:pb-3 flex-grow">
                        <h3 class="font-serif text-lg sm:text-2xl font-bold text-white group-hover:text-gold-400 transition-colors mb-1.5 sm:mb-2 leading-snug">
                            {{ $dish->name }}
                        </h3>
                        <p class="text-xs sm:text-[13px] text-gray-300 leading-relaxed line-clamp-2 font-normal">
                            {{ $dish->description }}
                        </p>
                    </div>
                </div>

                <!-- Price & Ordering Controls -->
                <div class="p-4 sm:p-6 pt-3 border-t border-emerald-900/60 flex items-center justify-between gap-3">
                    <div>
                        <div class="flex items-baseline gap-2">
                            <span class="font-serif text-xl sm:text-3xl font-black text-gold-400 font-mono">
                                ₹{{ number_format($dish->effective_price, 0) }}
                            </span>
                            @if($dish->discounted_price)
                            <span class="text-xs text-gray-400 line-through font-mono">
                                ₹{{ number_format($dish->price, 0) }}
                            </span>
                            <span class="text-[10px] font-bold text-emerald-400 bg-emerald-950/80 px-1.5 py-0.5 rounded border border-emerald-500/30">
                                Save ₹{{ number_format($dish->price - $dish->discounted_price, 0) }}
                            </span>
                            @endif
                        </div>
                    </div>

                    <!-- Interactive Add Button & Live Stepper -->
                    <div id="dish-control-{{ $dish->id }}">
                        <button onclick="addDishToCart({{ json_encode($dish) }})" class="px-4 sm:px-5 py-2 sm:py-2.5 rounded-full bg-gradient-to-r from-amber-400 via-gold-500 to-yellow-500 hover:from-amber-300 hover:to-yellow-400 text-slate-950 font-black text-xs uppercase tracking-wider shadow-lg shadow-gold-500/20 flex items-center gap-1.5 transform hover:scale-105 active:scale-95 transition-all">
                            <i class="fa-solid fa-plus text-[10px]"></i> Add To Order
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<!-- Floating Live Table Cart Bottom Drawer (Appears when items are added) -->
<div id="live-cart-bar" class="fixed left-3 right-3 sm:left-4 sm:right-4 max-w-4xl mx-auto z-40 hidden transition-all duration-300 transform translate-y-2" style="bottom: calc(1rem + env(safe-area-inset-bottom, 0px));">
    <div class="p-3.5 sm:p-5 rounded-2xl sm:rounded-3xl bg-[#041512]/95 backdrop-blur-xl border-2 border-gold-400 shadow-2xl flex items-center justify-between gap-3 sm:gap-4 text-white">
        <div class="flex items-center gap-2.5 sm:gap-3.5 min-w-0">
            <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl sm:rounded-2xl bg-gradient-to-br from-amber-400 via-gold-500 to-yellow-600 text-slate-950 flex items-center justify-center font-bold text-base sm:text-lg shadow-md flex-shrink-0">
                <i class="fa-solid fa-bell-concierge"></i>
            </div>
            <div class="truncate">
                <div class="flex items-center gap-1.5 sm:gap-2">
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-gold-300" id="cart-item-count">0 Items</span>
                    @if(isset($activeTable) && $activeTable)
                    <span class="px-2 py-0.5 rounded-full bg-emerald-900 border border-emerald-500/40 text-emerald-300 text-[9px] sm:text-[10px] font-bold whitespace-nowrap">
                        T-{{ $activeTable->table_number }}
                    </span>
                    @endif
                </div>
                <div class="flex items-baseline gap-1 mt-0.5">
                    <span class="text-[11px] sm:text-xs text-gray-300">Total:</span>
                    <span class="font-serif text-lg sm:text-2xl font-black text-gold-400 font-mono" id="cart-total-amount">₹0.00</span>
                    <span class="text-[9px] sm:text-[10px] text-gray-400 ml-1 hidden xs:inline">(Incl. 5% GST)</span>
                </div>
            </div>
        </div>

        <button onclick="openTableOrderModal()" class="px-4 sm:px-6 py-2.5 sm:py-3 rounded-full bg-gradient-to-r from-amber-400 via-gold-500 to-yellow-500 hover:from-amber-300 hover:to-yellow-400 text-slate-950 font-black text-xs uppercase tracking-widest flex items-center gap-1.5 sm:gap-2 shadow-xl hover:scale-105 transition-all flex-shrink-0">
            <span>Place Order</span> <i class="fa-solid fa-arrow-right text-[10px] sm:text-[11px]"></i>
        </button>
    </div>
</div>

<!-- Modal: Review & Submit Table Order -->
<div id="table-order-modal" class="fixed inset-0 z-50 hidden bg-black/85 backdrop-blur-md flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="admin-card max-w-lg w-full rounded-t-3xl sm:rounded-3xl p-5 sm:p-7 border-2 border-gold-500/50 shadow-2xl space-y-4 sm:space-y-5 max-h-[88vh] sm:max-h-[90vh] overflow-y-auto relative bg-[#041612]" style="-webkit-overflow-scrolling: touch; padding-bottom: max(1.5rem, env(safe-area-inset-bottom, 0px));">
        <div class="flex items-center justify-between pb-3 border-b border-emerald-900/80">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-utensils text-gold-400 text-lg"></i>
                <h3 class="font-serif text-lg sm:text-xl font-bold text-white">Review Your Table Order</h3>
            </div>
            <button onclick="document.getElementById('table-order-modal').classList.add('hidden')" class="text-gray-400 hover:text-white text-lg p-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Order Station Banner -->
        <div class="p-3 sm:p-3.5 rounded-2xl bg-emerald-950/80 border border-gold-500/30 flex items-center justify-between text-xs">
            <span class="text-gray-300 font-medium">Ordering For Station:</span>
            <span class="font-serif font-black text-gold-400 text-sm">
                {{ isset($activeTable) && $activeTable ? "Table {$activeTable->table_number} ({$activeTable->name})" : 'Table Dine-In' }}
            </span>
        </div>

        <!-- Selected Items Review List -->
        <div class="space-y-3" id="order-modal-items">
            <!-- Dynamically populated -->
        </div>

        <!-- Price Breakdown -->
        <div class="p-4 rounded-2xl bg-[#031511] border border-emerald-900/80 space-y-1.5 text-xs">
            <div class="flex justify-between text-gray-300">
                <span>Subtotal</span>
                <span class="font-mono text-white" id="modal-subtotal">₹0.00</span>
            </div>
            <div class="flex justify-between text-gray-300">
                <span>GST (5%)</span>
                <span class="font-mono text-white" id="modal-tax">₹0.00</span>
            </div>
            <div class="pt-2 border-t border-emerald-900 flex justify-between items-baseline">
                <span class="font-bold text-white">Grand Total</span>
                <span class="font-serif text-xl font-black text-gold-400 font-mono" id="modal-grand-total">₹0.00</span>
            </div>
        </div>

        <!-- Guest Details Form -->
        <form id="table-order-form" onsubmit="submitTableOrder(event)" class="space-y-4 text-xs">
            <input type="hidden" name="table_token" id="order-table-token" value="{{ isset($activeTable) && $activeTable ? $activeTable->qr_token : '01' }}">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Your Name (Optional)</label>
                    <input type="text" name="customer_name" id="order-cust-name" placeholder="Guest" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white placeholder-gray-500">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Mobile No. (For Bill updates)</label>
                    <input type="tel" name="customer_phone" id="order-cust-phone" placeholder="9876543210" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white placeholder-gray-500">
                </div>
            </div>

            <div>
                <label class="block font-bold text-gray-300 mb-1">Special Cooking Instructions for Chef</label>
                <textarea name="special_instructions" id="order-cust-notes" rows="2" placeholder="e.g., Less spicy, no coriander, extra onions on the side..." class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white placeholder-gray-500"></textarea>
            </div>

            <button type="submit" id="btn-submit-order" class="w-full py-3.5 sm:py-4 rounded-full bg-gradient-to-r from-amber-400 via-gold-500 to-yellow-500 hover:from-amber-300 hover:to-yellow-400 text-slate-950 text-xs font-serif font-black uppercase tracking-widest shadow-xl flex items-center justify-center gap-2 hover:scale-[1.02] transition">
                <i class="fa-solid fa-paper-plane"></i> Send Order Directly to Kitchen
            </button>
        </form>
    </div>
</div>

<!-- Modal: Previous Orders Placed from this Table Today (Multiple Orders Logic) -->
@if(isset($tableOrders) && $tableOrders->isNotEmpty())
<div id="table-orders-history-modal" class="fixed inset-0 z-50 hidden bg-black/85 backdrop-blur-md flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="admin-card max-w-lg w-full rounded-t-3xl sm:rounded-3xl p-5 sm:p-7 border-2 border-gold-500/40 shadow-2xl space-y-4 max-h-[88vh] sm:max-h-[90vh] overflow-y-auto relative bg-[#041612]" style="-webkit-overflow-scrolling: touch; padding-bottom: max(1.5rem, env(safe-area-inset-bottom, 0px));">
        <div class="flex items-center justify-between pb-3 border-b border-emerald-900/80">
            <div>
                <h3 class="font-serif text-lg font-bold text-white">Table {{ $activeTable->table_number }} Orders Today</h3>
                <span class="text-xs text-gray-400">Total {{ $tableOrders->count() }} separate orders placed at this table</span>
            </div>
            <button onclick="toggleTableOrdersModal()" class="text-gray-400 hover:text-white p-1">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="space-y-3">
            @foreach($tableOrders as $tOrd)
            <div class="p-4 rounded-2xl bg-[#041512] border border-emerald-900/80 space-y-2 text-xs">
                <div class="flex items-center justify-between pb-1 border-b border-emerald-900">
                    <span class="font-bold text-gold-400 font-mono">#{{ $tOrd->order_number }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $tOrd->order_status === 'pending' ? 'bg-rose-500/20 text-rose-300' : ($tOrd->order_status === 'preparing' ? 'bg-amber-500/20 text-amber-300' : 'bg-emerald-500/20 text-emerald-300') }}">
                        {{ $tOrd->status_label }}
                    </span>
                </div>
                <div class="space-y-1 py-1">
                    @foreach($tOrd->items as $tItm)
                    <div class="flex justify-between text-gray-300">
                        <span>{{ $tItm->quantity }}× {{ $tItm->item_name }}</span>
                        <span class="font-mono">₹{{ number_format($tItm->subtotal, 2) }}</span>
                    </div>
                    @endforeach
                </div>
                <div class="pt-1 border-t border-emerald-900/60 flex justify-between text-white font-bold">
                    <span>Order Total</span>
                    <span class="font-serif text-gold-400 font-bold">₹{{ number_format($tOrd->total_amount, 2) }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="p-3 rounded-2xl bg-emerald-950 border border-gold-500/30 flex justify-between items-center text-xs">
            <span class="font-bold text-gray-300">Combined Table Total</span>
            <span class="font-serif text-xl font-black text-gold-400">
                ₹{{ number_format($tableOrders->sum('total_amount'), 2) }}
            </span>
        </div>
    </div>
</div>
@endif

<!-- Floating Quick-Action for AI Review -->
@if(isset($activeTable) && $activeTable)
<button id="floating-ai-review-btn" onclick="openAiReviewModal()" class="fixed left-4 sm:left-6 z-40 px-3.5 sm:px-4 py-2 sm:py-2.5 rounded-full bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-400 hover:to-yellow-400 text-slate-950 font-black text-xs uppercase tracking-wider shadow-2xl border border-yellow-300 flex items-center gap-1.5 sm:gap-2 transform hover:scale-105 transition-all duration-300" style="bottom: calc(1.5rem + env(safe-area-inset-bottom, 0px));" title="Rate & Review with AI">
    <i class="fa-solid fa-wand-magic-sparkles text-xs sm:text-sm"></i> ⭐ AI Review
</button>
@endif

<!-- Modal: Unified AI Review Assistant (Embedded into Menu Experience) -->
<div id="ai-review-modal" class="fixed inset-0 z-50 hidden bg-black/85 backdrop-blur-md flex items-end sm:items-center justify-center p-0 sm:p-4">
    <div class="admin-card max-w-lg w-full rounded-t-3xl sm:rounded-3xl p-5 sm:p-7 border-2 border-gold-500/50 shadow-2xl space-y-4 sm:space-y-5 max-h-[88vh] sm:max-h-[90vh] overflow-y-auto relative bg-[#041612]" style="-webkit-overflow-scrolling: touch; padding-bottom: max(1.5rem, env(safe-area-inset-bottom, 0px));">
        <div class="flex items-center justify-between pb-3 border-b border-emerald-900/80">
            <div class="flex items-center gap-2.5">
                <i class="fa-solid fa-wand-magic-sparkles text-gold-400"></i>
                <div>
                    <h3 class="font-serif text-lg font-bold text-white">Share Your Dining Experience</h3>
                    <span class="text-[11px] text-gold-300">
                        {{ isset($activeTable) && $activeTable ? "Table {$activeTable->table_number} ({$activeTable->name})" : 'Dine-In Guest Review' }}
                    </span>
                </div>
            </div>
            <button onclick="closeAiReviewModal()" class="text-gray-400 hover:text-white text-lg">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- Rating Stars -->
        <div class="text-center space-y-2">
            <span class="text-[11px] uppercase tracking-wider text-gold-400 font-bold block">1. Rate Your Experience</span>
            <div class="flex items-center justify-center gap-2 text-2xl" id="menu-star-container">
                <button type="button" onclick="setMenuRating(1)" class="menu-star text-gold-400 transform hover:scale-125 transition" data-v="1"><i class="fa-solid fa-star"></i></button>
                <button type="button" onclick="setMenuRating(2)" class="menu-star text-gold-400 transform hover:scale-125 transition" data-v="2"><i class="fa-solid fa-star"></i></button>
                <button type="button" onclick="setMenuRating(3)" class="menu-star text-gold-400 transform hover:scale-125 transition" data-v="3"><i class="fa-solid fa-star"></i></button>
                <button type="button" onclick="setMenuRating(4)" class="menu-star text-gold-400 transform hover:scale-125 transition" data-v="4"><i class="fa-solid fa-star"></i></button>
                <button type="button" onclick="setMenuRating(5)" class="menu-star text-gold-400 transform hover:scale-125 transition" data-v="5"><i class="fa-solid fa-star"></i></button>
            </div>
            <span id="menu-rating-label" class="text-xs font-serif font-bold text-gold-300 block">5 Stars – Outstanding Dining</span>
        </div>

        <!-- Topics -->
        <div class="space-y-2 pt-2 border-t border-emerald-900/80">
            <span class="text-[11px] uppercase tracking-wider text-gold-400 font-bold block">2. Highlights (Select all that apply)</span>
            <div class="flex flex-wrap gap-1.5" id="menu-topic-chips">
                @php
                    $mTopics = ['Food Quality', 'Taste & Flavour', 'Service Quality', 'Staff Behaviour', 'Ambience', 'Cleanliness'];
                @endphp
                @foreach($mTopics as $idx => $mt)
                <button type="button" onclick="toggleMenuTopic(this, '{{ $mt }}')" class="menu-topic px-3 py-1 rounded-full text-xs transition {{ $idx < 2 ? 'bg-gold-500/20 text-gold-200 border border-gold-400 font-bold' : 'bg-emerald-950 text-gray-300 border border-emerald-900' }}">
                    {{ $mt }}
                </button>
                @endforeach
            </div>
        </div>

        <!-- Language & AI Generator -->
        <div class="space-y-2 pt-2 border-t border-emerald-900/80">
            <div class="flex items-center justify-between">
                <span class="text-[11px] uppercase tracking-wider text-gold-400 font-bold">3. Language &amp; AI Assist</span>
                <div class="flex items-center bg-emerald-950 rounded-xl p-0.5 border border-gold-500/30 text-xs">
                    <button type="button" onclick="setMenuLanguage('en')" id="mlang-en" class="px-2.5 py-0.5 rounded-lg font-bold bg-gold-500 text-slate-950">EN</button>
                    <button type="button" onclick="setMenuLanguage('hi')" id="mlang-hi" class="px-2.5 py-0.5 rounded-lg text-gray-300">HI</button>
                    <button type="button" onclick="setMenuLanguage('hinglish')" id="mlang-hinglish" class="px-2.5 py-0.5 rounded-lg text-gray-300">Hinglish</button>
                </div>
            </div>

            <button type="button" onclick="generateMenuAiReview()" id="btn-menu-ai-generate" class="w-full py-2.5 rounded-xl bg-gradient-to-r from-emerald-800 to-emerald-700 hover:from-emerald-700 hover:to-emerald-600 border border-gold-500/40 text-gold-200 text-xs font-bold uppercase tracking-wider flex items-center justify-center gap-2 shadow transition">
                <i class="fa-solid fa-wand-magic-sparkles text-gold-400"></i> Generate AI Review Drafts
            </button>
        </div>

        <!-- AI Drafts -->
        <div id="menu-ai-box" class="space-y-1.5 hidden">
            <span class="text-[10px] uppercase text-gold-400 font-bold block">Click any option to use:</span>
            <div id="menu-suggestions-list" class="space-y-1.5"></div>
        </div>

        <!-- Textarea -->
        <div class="space-y-1">
            <label class="block text-[11px] uppercase tracking-wider text-gold-300 font-bold">Your Review Text</label>
            <textarea id="menu-final-review" rows="3" class="w-full bg-emerald-950 border border-gold-500/30 rounded-2xl p-3 text-xs text-white placeholder-gray-500 focus:outline-none focus:border-gold-400" placeholder="Wonderful dining experience with royal flavours..."></textarea>
        </div>

        <div id="menu-review-alert" class="hidden text-xs p-3 rounded-xl"></div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-emerald-900/80">
            <button type="button" onclick="submitMenuReview(true)" class="flex-1 py-3 rounded-full bg-gradient-to-r from-amber-500 to-yellow-500 hover:from-amber-400 hover:to-yellow-400 text-slate-950 font-black text-xs uppercase tracking-wider flex items-center justify-center gap-2 shadow-lg transition">
                <i class="fa-brands fa-google"></i> Copy &amp; Post to Google
            </button>
            <button type="button" onclick="submitMenuReview(false)" class="px-4 py-3 rounded-full bg-emerald-950 hover:bg-emerald-900 text-gold-300 border border-gold-500/40 font-bold text-xs uppercase tracking-wider transition">
                Save Review
            </button>
        </div>
    </div>
</div>

<script>
    // Unified AI Review Modal Logic
    let menuRating = 5;
    let menuTopics = ['Food Quality', 'Taste & Flavour'];
    let menuLang = 'en';
    const menuQrCodeId = {{ isset($activeTable) && $activeTable && $activeTable->qr_code_id ? $activeTable->qr_code_id : 'null' }};
    const googleReviewUrl = "{{ \App\Models\Setting::get('google_review_url', 'https://g.page/r/AURA-RESTAURANT/review') }}";

    function openAiReviewModal() {
        document.getElementById('ai-review-modal').classList.remove('hidden');
        if (!document.getElementById('menu-final-review').value) {
            generateMenuAiReview();
        }
    }

    function closeAiReviewModal() {
        document.getElementById('ai-review-modal').classList.add('hidden');
    }

    function setMenuRating(val) {
        menuRating = val;
        const stars = document.querySelectorAll('.menu-star');
        stars.forEach((s, i) => {
            if (i < val) {
                s.className = "menu-star text-gold-400 transform hover:scale-125 transition";
            } else {
                s.className = "menu-star text-gray-600 transform hover:scale-125 transition";
            }
        });
        const labels = {
            1: "1 Star – Needs Immediate Improvement",
            2: "2 Stars – Below Expectations",
            3: "3 Stars – Average Experience",
            4: "4 Stars – Very Pleasing Dining",
            5: "5 Stars – Outstanding Dining"
        };
        document.getElementById('menu-rating-label').textContent = labels[val] || "5 Stars";
    }

    function toggleMenuTopic(el, t) {
        const idx = menuTopics.indexOf(t);
        if (idx > -1) {
            menuTopics.splice(idx, 1);
            el.className = "menu-topic px-3 py-1 rounded-full text-xs transition bg-emerald-950 text-gray-300 border border-emerald-900";
        } else {
            menuTopics.push(t);
            el.className = "menu-topic px-3 py-1 rounded-full text-xs transition bg-gold-500/20 text-gold-200 border border-gold-400 font-bold";
        }
    }

    function setMenuLanguage(lang) {
        menuLang = lang;
        ['en', 'hi', 'hinglish'].forEach(l => {
            const btn = document.getElementById('mlang-' + l);
            if (btn) {
                btn.className = (l === lang) ? "px-2.5 py-0.5 rounded-lg font-bold bg-gold-500 text-slate-950" : "px-2.5 py-0.5 rounded-lg text-gray-300";
            }
        });
        generateMenuAiReview();
    }

    async function generateMenuAiReview() {
        const btn = document.getElementById('btn-menu-ai-generate');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-1"></i> Formulating...';

        try {
            const res = await fetch("{{ route('api.review.suggest') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    rating: menuRating,
                    topics: menuTopics,
                    language: menuLang
                })
            });
            const data = await res.json();
            if (data.success && data.suggestions && data.suggestions.length > 0) {
                const list = document.getElementById('menu-suggestions-list');
                list.innerHTML = '';
                data.suggestions.forEach((text, i) => {
                    const row = document.createElement('div');
                    row.className = "p-2 rounded-xl bg-emerald-950/90 border border-gold-500/30 text-xs text-gray-300 hover:border-gold-400 cursor-pointer transition";
                    row.innerHTML = `<strong>Draft ${i+1}:</strong> ${text}`;
                    row.onclick = () => {
                        document.getElementById('menu-final-review').value = text;
                    };
                    list.appendChild(row);
                });
                document.getElementById('menu-ai-box').classList.remove('hidden');
                document.getElementById('menu-final-review').value = data.suggestions[0];
            }
        } catch (e) {
            console.error(e);
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-wand-magic-sparkles text-gold-400"></i> Generate AI Review Drafts';
        }
    }

    async function submitMenuReview(openGoogle) {
        const reviewText = document.getElementById('menu-final-review').value;
        const alertBox = document.getElementById('menu-review-alert');

        if (!reviewText) {
            alert('Please select or enter your review before saving.');
            return;
        }

        if (openGoogle) {
            navigator.clipboard.writeText(reviewText);
        }

        try {
            const res = await fetch("{{ route('api.review.submit') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    qr_code_id: menuQrCodeId,
                    customer_name: '{{ isset($activeTable) && $activeTable ? "Table {$activeTable->table_number} Diner" : "Guest Diner" }}',
                    rating: menuRating,
                    topics: menuTopics,
                    final_review: reviewText,
                    language: menuLang
                })
            });
            const data = await res.json();
            if (data.success) {
                alertBox.className = "text-center text-xs p-3 rounded-xl bg-emerald-900 text-emerald-100 border border-emerald-400 block";
                alertBox.innerHTML = '<i class="fa-solid fa-circle-check mr-1.5"></i> Thank you! Review saved successfully.';

                if (openGoogle) {
                    fetch("{{ route('api.review.track-google') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ qr_code_id: menuQrCodeId })
                    });
                    setTimeout(() => {
                        window.open(googleReviewUrl, '_blank');
                    }, 500);
                }
            }
        } catch (err) {
            console.error(err);
        }
    }
</script>

<script>
    // Global Dishes Map for Dynamic Cart Transitions
    window.dishesMap = @json($menuItems->keyBy('id'));

    // Live In-Memory Cart State
    let cart = {};

    function addDishToCart(dish) {
        if (!cart[dish.id]) {
            cart[dish.id] = {
                id: dish.id,
                name: dish.name,
                price: parseFloat(dish.effective_price),
                quantity: 1,
                instructions: ''
            };
        } else {
            cart[dish.id].quantity++;
        }
        updateDishCardUI(dish.id);
        renderLiveCartBar();
    }

    function decrementDishInCart(dishId) {
        if (cart[dishId]) {
            cart[dishId].quantity--;
            if (cart[dishId].quantity <= 0) {
                delete cart[dishId];
            }
        }
        updateDishCardUI(dishId);
        renderLiveCartBar();
    }

    function incrementDishInCart(dishId) {
        if (cart[dishId]) {
            cart[dishId].quantity++;
        }
        updateDishCardUI(dishId);
        renderLiveCartBar();
    }

    function updateDishCardUI(dishId) {
        const container = document.getElementById(`dish-control-${dishId}`);
        if (!container) return;

        if (cart[dishId] && cart[dishId].quantity > 0) {
            container.innerHTML = `
                <div class="flex items-center gap-2 bg-[#020e0b] p-1 rounded-full border border-gold-400 shadow-md">
                    <button type="button" onclick="decrementDishInCart(${dishId})" class="w-8 h-8 rounded-full bg-[#051c17] hover:bg-gold-500 hover:text-slate-950 text-gold-400 flex items-center justify-center font-bold text-sm transition">
                        <i class="fa-solid fa-minus text-[10px]"></i>
                    </button>
                    <span class="w-6 text-center font-serif text-sm font-black text-white font-mono">${cart[dishId].quantity}</span>
                    <button type="button" onclick="incrementDishInCart(${dishId})" class="w-8 h-8 rounded-full bg-[#051c17] hover:bg-gold-500 hover:text-slate-950 text-gold-400 flex items-center justify-center font-bold text-sm transition">
                        <i class="fa-solid fa-plus text-[10px]"></i>
                    </button>
                </div>
            `;
        } else {
            const dishObj = window.dishesMap && window.dishesMap[dishId] ? window.dishesMap[dishId] : { id: dishId };
            container.innerHTML = `
                <button onclick='addDishToCart(${JSON.stringify(dishObj)})' class="px-5 py-2.5 rounded-full bg-gradient-to-r from-amber-400 via-gold-500 to-yellow-500 hover:from-amber-300 hover:to-yellow-400 text-slate-950 font-black text-xs uppercase tracking-wider shadow-lg shadow-gold-500/20 flex items-center gap-1.5 transform hover:scale-105 active:scale-95 transition-all">
                    <i class="fa-solid fa-plus text-[10px]"></i> Add To Order
                </button>
            `;
        }
    }

    function renderLiveCartBar() {
        const bar = document.getElementById('live-cart-bar');
        const countSpan = document.getElementById('cart-item-count');
        const totalSpan = document.getElementById('cart-total-amount');
        const whatsappBtn = document.getElementById('whatsapp-floating-concierge');
        const aiReviewBtn = document.getElementById('floating-ai-review-btn');

        const items = Object.values(cart);
        const totalItemsCount = items.reduce((sum, item) => sum + item.quantity, 0);

        if (totalItemsCount > 0) {
            const subtotal = items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const gst = subtotal * 0.05;
            const grandTotal = subtotal + gst;

            countSpan.textContent = `${totalItemsCount} ${totalItemsCount === 1 ? 'Dish' : 'Dishes'}`;
            totalSpan.textContent = `₹${grandTotal.toFixed(2)}`;
            bar.classList.remove('hidden');

            if (whatsappBtn) whatsappBtn.style.bottom = 'calc(5.5rem + env(safe-area-inset-bottom, 0px))';
            if (aiReviewBtn) aiReviewBtn.style.bottom = 'calc(5.5rem + env(safe-area-inset-bottom, 0px))';
        } else {
            bar.classList.add('hidden');
            if (whatsappBtn) whatsappBtn.style.bottom = 'calc(1.5rem + env(safe-area-inset-bottom, 0px))';
            if (aiReviewBtn) aiReviewBtn.style.bottom = 'calc(1.5rem + env(safe-area-inset-bottom, 0px))';
        }
    }

    function openTableOrderModal() {
        const items = Object.values(cart);
        if (items.length === 0) return;

        const container = document.getElementById('order-modal-items');
        container.innerHTML = '';

        let subtotal = 0;
        items.forEach(it => {
            const lineTotal = it.price * it.quantity;
            subtotal += lineTotal;

            const div = document.createElement('div');
            div.className = "p-3 rounded-2xl bg-[#031511] border border-emerald-900/60 flex items-center justify-between gap-3 text-xs";
            div.innerHTML = `
                <div class="flex-grow">
                    <span class="font-serif font-bold text-white text-sm block">${it.name}</span>
                    <span class="text-gold-400 font-mono">₹${it.price.toFixed(2)} each</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="decrementDishInCart(${it.id}); openTableOrderModal();" class="w-6 h-6 rounded-full bg-emerald-950 border border-gold-500/40 text-gold-300 flex items-center justify-center font-bold">
                        -
                    </button>
                    <span class="font-bold text-white font-mono px-1">${it.quantity}</span>
                    <button type="button" onclick="incrementDishInCart(${it.id}); openTableOrderModal();" class="w-6 h-6 rounded-full bg-emerald-950 border border-gold-500/40 text-gold-300 flex items-center justify-center font-bold">
                        +
                    </button>
                    <span class="font-bold text-white font-mono ml-2">₹${lineTotal.toFixed(2)}</span>
                </div>
            `;
            container.appendChild(div);
        });

        const tax = subtotal * 0.05;
        const grand = subtotal + tax;

        document.getElementById('modal-subtotal').textContent = `₹${subtotal.toFixed(2)}`;
        document.getElementById('modal-tax').textContent = `₹${tax.toFixed(2)}`;
        document.getElementById('modal-grand-total').textContent = `₹${grand.toFixed(2)}`;

        document.getElementById('table-order-modal').classList.remove('hidden');
    }

    async function submitTableOrder(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-submit-order');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Sending Order to Kitchen...';

        const items = Object.values(cart).map(it => ({
            id: it.id,
            quantity: it.quantity,
            instructions: it.instructions || ''
        }));

        const payload = {
            table_token: document.getElementById('order-table-token').value,
            items: items,
            customer_name: document.getElementById('order-cust-name').value || null,
            customer_phone: document.getElementById('order-cust-phone').value || null,
            special_instructions: document.getElementById('order-cust-notes').value || null
        };

        try {
            const res = await fetch("{{ route('order.place-table-order') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const data = await res.json();
            if (data.success) {
                cart = {};
                renderLiveCartBar();
                document.getElementById('table-order-modal').classList.add('hidden');
                window.location.href = data.redirect;
            } else {
                throw new Error(data.message || 'Order submission failed.');
            }
        } catch (err) {
            alert(err.message || 'Failed to submit order. Please check with your server.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fa-solid fa-paper-plane"></i> Send Order Directly to Kitchen';
        }
    }

    function toggleTableOrdersModal() {
        const modal = document.getElementById('table-orders-history-modal');
        if (modal) {
            modal.classList.toggle('hidden');
        }
    }
</script>
@endsection
