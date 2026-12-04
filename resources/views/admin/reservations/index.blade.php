@extends('admin.layouts.admin')

@section('title', 'Table Reservations Schedule | AURA Admin')

@section('admin-content')
<div class="space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Table Reservations Schedule</h1>
            <p class="text-xs text-gray-400 mt-1">Manage diner reservations, seating preferences, and arrival confirmations.</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="admin-card rounded-2xl p-4 border border-gold-500/20 shadow-lg">
        <form action="{{ route('admin.reservations.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <div>
                <input type="date" name="date" value="{{ $date }}" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none">
            </div>
            <div>
                <select name="status" class="w-full bg-emerald-950/80 border border-gold-500/30 rounded-xl px-3 py-2 text-xs text-white focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ $status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="seated" {{ $status === 'seated' ? 'selected' : '' }}>Seated</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="w-full py-2 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider">
                    Filter Reservations
                </button>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="admin-card rounded-2xl border border-gold-500/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-emerald-950 text-gold-300 uppercase tracking-wider font-semibold border-b border-emerald-900/80">
                    <tr>
                        <th class="p-4">Reference</th>
                        <th class="p-4">Guest</th>
                        <th class="p-4">Party Size</th>
                        <th class="p-4">Date & Time</th>
                        <th class="p-4">Seating Ambience</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Update Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-900/60 text-gray-300">
                    @forelse($reservations as $res)
                    <tr class="hover:bg-emerald-900/30 transition">
                        <td class="p-4 font-mono font-bold text-gold-300">{{ $res->booking_reference }}</td>
                        <td class="p-4">
                            <span class="text-white font-bold block">{{ $res->customer_name }}</span>
                            <span class="text-[10px] text-gray-400">{{ $res->customer_phone }}</span>
                        </td>
                        <td class="p-4 font-bold text-white">{{ $res->guest_count }} Guests</td>
                        <td class="p-4">
                            <span class="text-white font-medium block">{{ $res->reservation_date->format('M d, Y') }}</span>
                            <span class="text-gold-400 font-semibold">{{ date('h:i A', strtotime($res->reservation_time)) }}</span>
                        </td>
                        <td class="p-4 text-gray-300">{{ $res->table_preference }}</td>
                        <td class="p-4">
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $res->status === 'confirmed' ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/40' : ($res->status === 'pending' ? 'bg-amber-500/20 text-amber-300 border border-amber-500/40' : 'bg-gray-800 text-gray-400') }}">
                                {{ $res->status }}
                            </span>
                        </td>
                        <td class="p-4 text-right">
                            <form action="{{ route('admin.reservations.update-status', $res->id) }}" method="POST" class="inline-flex items-center gap-1.5">
                                @csrf
                                <select name="status" class="bg-emerald-950 border border-gold-500/30 rounded-lg px-2 py-1 text-[11px] text-white">
                                    <option value="pending" {{ $res->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $res->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="seated" {{ $res->status === 'seated' ? 'selected' : '' }}>Seated</option>
                                    <option value="completed" {{ $res->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $res->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg btn-gold text-[10px] font-bold uppercase">
                                    Set
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-8 text-center text-gray-400">No reservations found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-emerald-900/80">
            {{ $reservations->links() }}
        </div>
    </div>

</div>
@endsection

