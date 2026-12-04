@extends('admin.layouts.admin')

@section('title', 'AI Customer Reviews & Feedback Automation | AURA Admin')

@section('admin-content')
<div class="space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white flex items-center gap-3">
                <i class="fa-solid fa-wand-magic-sparkles text-gold-400"></i> AI Reviews &amp; Customer Ratings
            </h1>
            <p class="text-xs text-gray-400 mt-1">Manage AI review suggestions, track verified guest sentiment, and boost Google Reviews.</p>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="document.getElementById('add-qr-modal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl btn-gold text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 shadow-md">
                <i class="fa-solid fa-qrcode"></i> Create Single QR
            </button>
            <button onclick="document.getElementById('batch-qr-modal').classList.remove('hidden')" class="px-4 py-2.5 rounded-xl bg-emerald-900 border border-gold-500/40 text-gold-300 hover:bg-emerald-800 text-xs font-bold uppercase tracking-wider flex items-center gap-1.5 transition">
                <i class="fa-solid fa-layer-group"></i> Batch Generate Tables
            </button>
        </div>
    </div>

    <!-- Analytics Dashboard Strip (Mandatory per Section 6) -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="admin-card rounded-2xl p-4 border border-gold-500/20 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-gray-400 block mb-1">Total QR Scans</span>
            <span class="font-serif text-2xl font-bold text-white">{{ number_format($totalScans) }}</span>
            <span class="text-[10px] text-gray-400 block mt-1">Camera scan events</span>
        </div>

        <div class="admin-card rounded-2xl p-4 border border-emerald-500/30 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-emerald-400 block mb-1">Reviews Submitted</span>
            <span class="font-serif text-2xl font-bold text-emerald-300">{{ number_format($totalReviews) }}</span>
            <span class="text-[10px] text-emerald-400 block mt-1">Verified guest reviews</span>
        </div>

        <div class="admin-card rounded-2xl p-4 border border-blue-500/30 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-blue-400 block mb-1">Google Review Clicks</span>
            <span class="font-serif text-2xl font-bold text-blue-300">{{ number_format($googleClicks) }}</span>
            <span class="text-[10px] text-blue-400 block mt-1">Redirected to Google</span>
        </div>

        <div class="admin-card rounded-2xl p-4 border border-gold-500/40 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-gold-400 block mb-1">Average Customer Rating</span>
            <span class="font-serif text-2xl font-bold text-gold-400">{{ number_format($averageRating, 1) }} ★</span>
            <span class="text-[10px] text-gold-300 block mt-1">Consistently high praise</span>
        </div>

        <div class="admin-card rounded-2xl p-4 border border-purple-500/30 shadow-lg">
            <span class="text-[10px] uppercase tracking-wider text-purple-400 block mb-1">Scan Conversion Rate</span>
            <span class="font-serif text-2xl font-bold text-purple-300">{{ $conversionRate }}%</span>
            <span class="text-[10px] text-purple-400 block mt-1">Scans to completed review</span>
        </div>
    </div>

    <!-- Active QR Codes & Standees Table -->
    <div class="admin-card rounded-2xl border border-gold-500/20 overflow-hidden shadow-2xl">
        <div class="p-4 bg-emerald-950 border-b border-emerald-900/80 font-bold text-xs uppercase tracking-wider text-gold-300 flex items-center justify-between">
            <span>Customer AI Review QR Codes & Standees</span>
            <span class="text-[11px] text-gray-400 lowercase font-normal">{{ count($qrCodes) }} codes registered</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-emerald-900/40 text-gold-300 uppercase font-semibold">
                    <tr>
                        <th class="p-3 pl-4">QR Preview</th>
                        <th class="p-3">Title / Table</th>
                        <th class="p-3">Type</th>
                        <th class="p-3 text-center">Scans</th>
                        <th class="p-3 text-center">Reviews</th>
                        <th class="p-3 text-center">Google Clicks</th>
                        <th class="p-3 text-right">Printable Standee</th>
                        <th class="p-3 text-right pr-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-900/60 text-gray-300">
                    @forelse($qrCodes as $qr)
                    <tr class="hover:bg-emerald-900/30 transition">
                        <td class="p-3 pl-4">
                            <a href="{{ route('qr.svg', $qr->code) }}" target="_blank" class="block w-12 h-12 bg-white p-1 rounded-lg border border-gold-500/40 hover:scale-105 transition">
                                <img src="{{ route('qr.svg', $qr->code) }}" alt="QR" class="w-full h-full object-contain">
                            </a>
                        </td>
                        <td class="p-3">
                            <span class="font-bold text-white text-sm block">{{ $qr->title }}</span>
                            <span class="font-mono text-[10px] text-gold-400">{{ $qr->code }}</span>
                        </td>
                        <td class="p-3 uppercase text-[10px] font-bold text-gray-300">
                            {{ $qr->type }}
                        </td>
                        <td class="p-3 text-center font-bold text-white">{{ $qr->scan_count }}</td>
                        <td class="p-3 text-center font-bold text-emerald-300">{{ $qr->review_count }}</td>
                        <td class="p-3 text-center font-bold text-blue-300">{{ $qr->google_clicks }}</td>
                        <td class="p-3 text-right">
                            <a href="{{ route('admin.qr-reviews.standee', $qr->id) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-900 border border-gold-500/40 hover:bg-gold-500 hover:text-emerald-950 text-gold-300 text-[10px] font-bold uppercase tracking-wider transition inline-flex items-center gap-1.5 shadow-md">
                                <i class="fa-solid fa-print"></i> Standee Card
                            </a>
                        </td>
                        <td class="p-3 text-right pr-4">
                            <form action="{{ route('admin.qr-reviews.destroy', $qr->id) }}" method="POST" onsubmit="return confirm('Delete QR Code {{ $qr->title }}?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 text-gray-500 hover:text-red-400 transition" title="Delete">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-400">No QR codes registered yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal: Create Single QR -->
<div id="add-qr-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-sm w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Create QR Code</h3>
            <button onclick="document.getElementById('add-qr-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form action="{{ route('admin.qr-reviews.store') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="block font-bold text-gray-300 mb-1">Title / Placement</label>
                <input type="text" name="title" required placeholder="e.g. VIP Velvet Lounge Standee" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Target Type</label>
                <select name="type" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                    <option value="table">Table Standee</option>
                    <option value="bill">Bill Receipt QR</option>
                    <option value="general">Restaurant General Standee</option>
                </select>
            </div>
            <div>
                <label class="block font-bold text-gray-300 mb-1">Table Number (If applicable)</label>
                <input type="text" name="table_number" placeholder="e.g. Table 7" class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
            </div>
            <button type="submit" class="w-full py-3 rounded-xl btn-gold font-bold uppercase tracking-wider text-xs">
                Generate QR Code
            </button>
        </form>
    </div>
</div>

<!-- Modal: Batch Generate Table QRs -->
<div id="batch-qr-modal" class="fixed inset-0 z-50 hidden bg-black/80 backdrop-blur-sm flex items-center justify-center p-4">
    <div class="admin-card max-w-sm w-full rounded-2xl p-6 border border-gold-500/40 shadow-2xl space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-emerald-900/80">
            <h3 class="font-serif text-lg font-bold text-white">Batch Generate Table QRs</h3>
            <button onclick="document.getElementById('batch-qr-modal').classList.add('hidden')" class="text-gray-400 hover:text-white">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <p class="text-[11px] text-gray-300">Generates unique trackable tent card QRs for each table in the range.</p>
        <form action="{{ route('admin.qr-reviews.batch-tables') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-bold text-gray-300 mb-1">Start Table No</label>
                    <input type="number" name="start_table" value="1" min="1" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
                <div>
                    <label class="block font-bold text-gray-300 mb-1">End Table No</label>
                    <input type="number" name="end_table" value="20" min="1" max="100" required class="w-full bg-emerald-950 border border-gold-500/30 rounded-xl px-3 py-2 text-white">
                </div>
            </div>
            <button type="submit" class="w-full py-3 rounded-xl btn-gold font-bold uppercase tracking-wider text-xs">
                Generate 20 Table Cards
            </button>
        </form>
    </div>
</div>
@endsection

