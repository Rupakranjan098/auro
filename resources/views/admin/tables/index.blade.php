@extends('admin.layouts.admin')

@section('title', 'Table QR Codes & Restaurant Tables | AURA Admin')

@section('admin-content')
<div class="space-y-8">

    <!-- Header & Quick Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white flex items-center gap-3">
                <i class="fa-solid fa-qrcode text-gold-400"></i> Table QR Codes &amp; Tables
            </h1>
            <p class="text-xs text-gray-400 mt-1">Manage unique table QR codes, download print-ready PNGs with brand crest, and track live table occupancy.</p>
        </div>
        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('admin.tables.print-all') }}" target="_blank" class="px-4 py-2.5 rounded-xl bg-emerald-900 border border-gold-500/40 text-gold-300 hover:bg-emerald-800 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition">
                <i class="fa-solid fa-print"></i> Print All QR Cards
            </a>
            <button onclick="document.getElementById('batch-modal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-emerald-900 border border-gold-500/40 text-gold-300 hover:bg-emerald-800 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition">
                <i class="fa-solid fa-layer-group"></i> Batch Generate
            </button>
            <button onclick="document.getElementById('add-table-modal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-md">
                <i class="fa-solid fa-plus"></i> Add Table
            </button>
        </div>
    </div>

    <!-- Visual KPI Statistics -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        <div class="admin-card p-4 rounded-2xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Total Tables</span>
            <span class="font-serif text-2xl font-bold text-white mt-1 block">{{ $totalTables }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-bold text-emerald-400 tracking-wider block">Available</span>
            <span class="font-serif text-2xl font-bold text-emerald-400 mt-1 block">{{ $availableTables }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-bold text-amber-400 tracking-wider block">Occupied / Active</span>
            <span class="font-serif text-2xl font-bold text-amber-400 mt-1 block">{{ $occupiedTables }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-bold text-gray-400 tracking-wider block">Today Orders</span>
            <span class="font-serif text-2xl font-bold text-gold-400 mt-1 block">{{ $totalOrdersToday }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-bold text-rose-400 tracking-wider block">Pending Kitchen</span>
            <span class="font-serif text-2xl font-bold text-rose-400 mt-1 block">{{ $pendingOrders }}</span>
        </div>
        <div class="admin-card p-4 rounded-2xl border border-gold-500/20 text-center">
            <span class="text-[10px] uppercase font-bold text-gold-400 tracking-wider block">Today Sales</span>
            <span class="font-serif text-2xl font-bold text-gold-400 mt-1 block">₹{{ number_format($totalSalesToday, 0) }}</span>
        </div>
    </div>

    <!-- Filters Strip -->
    <div class="flex items-center justify-between gap-4 flex-wrap bg-emerald-950/60 p-4 rounded-2xl border border-emerald-900/80">
        <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0">
            <a href="{{ route('admin.tables.index') }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase transition {{ !$status && !$area ? 'bg-gold-500 text-emerald-950' : 'bg-emerald-900/60 text-gray-300 hover:text-white' }}">
                All Tables ({{ $totalTables }})
            </a>
            <a href="{{ route('admin.tables.index', ['status' => 'available']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase transition {{ $status === 'available' ? 'bg-gold-500 text-emerald-950' : 'bg-emerald-900/60 text-gray-300 hover:text-white' }}">
                Available
            </a>
            <a href="{{ route('admin.tables.index', ['status' => 'occupied']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase transition {{ $status === 'occupied' ? 'bg-gold-500 text-emerald-950' : 'bg-emerald-900/60 text-gray-300 hover:text-white' }}">
                Occupied
            </a>
            @foreach($seatingAreas as $sa)
            <a href="{{ route('admin.tables.index', ['area' => $sa]) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold uppercase transition {{ $area === $sa ? 'bg-gold-500 text-emerald-950' : 'bg-emerald-900/60 text-gray-300 hover:text-white' }}">
                {{ $sa }}
            </a>
            @endforeach
        </div>

        <form action="{{ route('admin.tables.index') }}" method="GET" class="flex items-center gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search table # or name..." class="bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-1.5 text-xs text-white focus:outline-none focus:border-gold-500">
            <button type="submit" class="p-2 bg-emerald-900 rounded-xl text-gold-400 hover:text-white text-xs"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>

    <!-- Visual Table Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @forelse($tables as $table)
        <div class="admin-card rounded-2xl border {{ $table->status === 'occupied' ? 'border-amber-500/50 bg-[#0d2a23]' : 'border-gold-500/20' }} p-5 flex flex-col justify-between shadow-xl relative group transition hover:-translate-y-1">
            
            <!-- Table Header -->
            <div>
                <div class="flex items-center justify-between pb-3 border-b border-emerald-900/70">
                    <div>
                        <span class="text-xs uppercase tracking-wider text-gold-400 font-bold block">{{ $table->seating_area }}</span>
                        <h3 class="font-serif text-xl font-bold text-white mt-0.5">
                            Table {{ $table->table_number }}
                        </h3>
                        <span class="text-xs text-gray-400">{{ $table->name }}</span>
                    </div>
                    
                    <div class="flex flex-col items-end gap-1">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase {{ $table->status === 'available' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : ($table->status === 'occupied' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40 animate-pulse' : 'bg-blue-500/20 text-blue-300 border border-blue-500/40') }}">
                            {{ $table->status }}
                        </span>
                        <span class="text-[10px] text-gray-400"><i class="fa-solid fa-users text-[9px] mr-1"></i>{{ $table->capacity }} Seats</span>
                    </div>
                </div>

                <!-- Active Order Highlight (if occupied) -->
                @if($table->activeOrders->isNotEmpty())
                <div class="mt-3 p-2.5 rounded-xl bg-amber-950/60 border border-amber-500/40 text-xs text-amber-200 flex items-center justify-between">
                    <span class="font-semibold flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                        {{ $table->activeOrders->count() }} Active Order(s)
                    </span>
                    <a href="{{ route('admin.orders.table-orders', ['table' => $table->table_number]) }}" class="text-[10px] font-bold underline hover:text-white">View</a>
                </div>
                @endif

                <!-- QR Code Box -->
                <div class="my-4 p-3 bg-white rounded-2xl flex flex-col items-center justify-center shadow-inner relative">
                    <div class="w-36 h-36 flex items-center justify-center">
                        {!! $tableQrs[$table->id] ?? '' !!}
                    </div>
                    <div class="mt-1 text-center">
                        <span class="text-[9px] font-mono text-gray-700 font-bold block">Token: {{ $table->qr_token }}</span>
                    </div>
                </div>

                <!-- QR URL with Copy Button -->
                <div class="flex items-center gap-1.5 p-2 rounded-xl bg-emerald-950/70 border border-emerald-900 text-[11px] text-gray-300">
                    <i class="fa-solid fa-link text-gold-400 text-[10px]"></i>
                    <span class="truncate flex-1 font-mono text-[10px]">{{ $table->qr_url }}</span>
                    <button onclick="copyToClipboard('{{ $table->qr_url }}')" class="text-gold-400 hover:text-white text-xs px-1" title="Copy Table URL">
                        <i class="fa-regular fa-copy"></i>
                    </button>
                </div>
            </div>

            <!-- Table Actions Strip -->
            <div class="mt-4 pt-3 border-t border-emerald-900/70 flex items-center justify-between gap-1 flex-wrap">
                <!-- Download PNG -->
                <a href="{{ route('admin.tables.download-png', $table->id) }}" class="p-2 rounded-lg bg-emerald-900 hover:bg-emerald-800 text-gold-300 text-xs font-semibold flex items-center gap-1 shadow" title="Download High-Res PNG with Logo">
                    <i class="fa-solid fa-download"></i> <span class="hidden sm:inline text-[10px]">PNG</span>
                </a>

                <!-- View Standee -->
                <a href="{{ route('admin.tables.standee', $table->id) }}" target="_blank" class="p-2 rounded-lg bg-emerald-900 hover:bg-emerald-800 text-gold-300 text-xs font-semibold flex items-center gap-1 shadow" title="Print Tent Standee">
                    <i class="fa-solid fa-print"></i> <span class="hidden sm:inline text-[10px]">Standee</span>
                </a>

                <!-- Regenerate QR -->
                <form action="{{ route('admin.tables.regenerate-qr', $table->id) }}" method="POST" onsubmit="return confirm('Regenerate QR token for Table {{ $table->table_number }}? Previous QR code will stop working.');" class="inline">
                    @csrf
                    <button type="submit" class="p-2 rounded-lg bg-emerald-900 hover:bg-emerald-800 text-gray-300 hover:text-gold-300 text-xs shadow" title="Regenerate QR Token">
                        <i class="fa-solid fa-arrows-rotate"></i>
                    </button>
                </form>

                <!-- Edit Modal Trigger -->
                <button onclick="openEditTableModal({{ json_encode($table) }})" class="p-2 rounded-lg bg-emerald-900 hover:bg-emerald-800 text-gray-300 hover:text-white text-xs shadow" title="Edit Table Details">
                    <i class="fa-solid fa-pen-to-square"></i>
                </button>

                <!-- Toggle Active -->
                <form action="{{ route('admin.tables.toggle-active', $table->id) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="p-2 rounded-lg {{ $table->is_active ? 'text-emerald-400 hover:bg-emerald-900' : 'text-gray-500 hover:bg-gray-800' }} text-xs" title="{{ $table->is_active ? 'Deactivate Table' : 'Activate Table' }}">
                        <i class="fa-solid fa-power-off"></i>
                    </button>
                </form>

                <!-- Delete Table -->
                <form action="{{ route('admin.tables.destroy', $table->id) }}" method="POST" onsubmit="return confirm('Delete Table {{ $table->table_number }} and its QR code?');" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="p-2 rounded-lg text-gray-500 hover:text-red-400 hover:bg-red-500/10 text-xs" title="Delete Table">
                        <i class="fa-regular fa-trash-can"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-span-full py-16 text-center text-gray-400 admin-card rounded-2xl border border-gold-500/20">
            <i class="fa-solid fa-table-cells-large text-4xl text-gold-500/40 mb-3 block"></i>
            <h3 class="text-lg font-serif font-bold text-white mb-1">No Restaurant Tables Created</h3>
            <p class="text-xs text-gray-400 mb-4">Add your tables or use Batch Generate to create tables 01 through 20 automatically.</p>
            <button onclick="document.getElementById('batch-modal').classList.remove('hidden')" class="px-5 py-2.5 rounded-full btn-gold text-xs font-bold uppercase">
                Batch Generate Tables
            </button>
        </div>
        @endforelse
    </div>

</div>

<!-- Modal: Add Single Table -->
<div id="add-table-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-md w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Add Restaurant Table</h3>
            <button onclick="document.getElementById('add-table-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.tables.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-300 mb-1">Table Number (e.g. 01, 02, VIP-1)</label>
                <input type="text" name="table_number" required placeholder="01" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Display Name / Description</label>
                <input type="text" name="name" placeholder="Royal Emerald Booth" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Capacity (Guests)</label>
                    <input type="number" name="capacity" value="4" min="1" max="50" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Seating Area</label>
                    <input type="text" name="seating_area" value="Main Dining Hall" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>

            <div class="pt-3 border-t border-emerald-900/80 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('add-table-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-gray-800 text-gray-300 font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl btn-gold font-bold">Create Table &amp; QR</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Batch Generate Tables -->
<div id="batch-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-md w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Batch Generate Table QRs</h3>
            <button onclick="document.getElementById('batch-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.tables.batch') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-300 mb-1">Table Prefix (Optional)</label>
                <input type="text" name="prefix" placeholder="Leave empty for 01, 02 or type 'T-'" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Start Number</label>
                    <input type="number" name="start_num" value="1" min="1" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">End Number</label>
                    <input type="number" name="end_num" value="20" min="1" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Default Capacity</label>
                    <input type="number" name="capacity" value="4" min="1" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Seating Area</label>
                    <input type="text" name="seating_area" value="Main Dining Hall" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>

            <p class="text-[11px] text-gray-400 bg-emerald-950/80 p-2.5 rounded-xl border border-emerald-900">
                <i class="fa-solid fa-circle-info text-gold-400 mr-1"></i> Generates individual tables with secure random QR tokens in a single batch. Tables that already exist will be skipped safely.
            </p>

            <div class="pt-3 border-t border-emerald-900/80 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('batch-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-gray-800 text-gray-300 font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl btn-gold font-bold">Generate Tables</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal: Edit Table -->
<div id="edit-table-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-md w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Edit Table</h3>
            <button onclick="document.getElementById('edit-table-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="edit-table-form" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')
            <div>
                <label class="block font-bold text-gray-300 mb-1">Table Number</label>
                <input type="text" name="table_number" id="edit-table-number" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Display Name</label>
                <input type="text" name="name" id="edit-table-name" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Capacity</label>
                    <input type="number" name="capacity" id="edit-table-capacity" min="1" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Seating Area</label>
                    <input type="text" name="seating_area" id="edit-table-area" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Current Status</label>
                    <select name="status" id="edit-table-status" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                        <option value="available">Available</option>
                        <option value="occupied">Occupied</option>
                        <option value="reserved">Reserved</option>
                    </select>
                </div>
                <div class="flex items-center pt-5">
                    <label class="flex items-center gap-2 text-gray-300 cursor-pointer font-bold">
                        <input type="checkbox" name="is_active" id="edit-table-active" value="1" class="rounded accent-gold-500">
                        Active in System
                    </label>
                </div>
            </div>

            <div class="pt-3 border-t border-emerald-900/80 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('edit-table-modal').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-gray-800 text-gray-300 font-bold">Cancel</button>
                <button type="submit" class="px-5 py-2 rounded-xl btn-gold font-bold">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Table QR URL copied to clipboard: ' + text);
        });
    }

    function openEditTableModal(table) {
        const form = document.getElementById('edit-table-form');
        form.action = `/admin/tables/${table.id}`;
        document.getElementById('edit-table-number').value = table.table_number;
        document.getElementById('edit-table-name').value = table.name || '';
        document.getElementById('edit-table-capacity').value = table.capacity;
        document.getElementById('edit-table-area').value = table.seating_area;
        document.getElementById('edit-table-status').value = table.status;
        document.getElementById('edit-table-active').checked = Boolean(table.is_active);
        document.getElementById('edit-table-modal').classList.remove('hidden');
    }
</script>
@endsection

