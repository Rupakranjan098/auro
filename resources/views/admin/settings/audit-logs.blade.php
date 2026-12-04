@extends('admin.layouts.admin')

@section('title', 'Security Activity Audit Logs | AURA Admin')

@section('admin-content')
<div class="space-y-8">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-emerald-900/80">
        <div>
            <h1 class="font-serif text-2xl sm:text-3xl font-bold text-white">Security & Administrative Audit Logs</h1>
            <p class="text-xs text-gray-400 mt-1">Immutable record of administrative actions, credential modifications, and refund issuances.</p>
        </div>
        <div class="text-xs text-emerald-400 font-semibold bg-emerald-950 px-3.5 py-1.5 rounded-xl border border-gold-500/30 flex items-center gap-2">
            <i class="fa-solid fa-shield-halved text-gold-400"></i> Strict Audit Trail Enabled
        </div>
    </div>

    <!-- Audit Logs Table (Mandatory per Section 3 & 7) -->
    <div class="admin-card rounded-2xl border border-gold-500/20 overflow-hidden shadow-2xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-emerald-950 text-gold-300 uppercase tracking-wider font-semibold border-b border-emerald-900/80">
                    <tr>
                        <th class="p-4">Timestamp</th>
                        <th class="p-4">Staff User</th>
                        <th class="p-4">Action</th>
                        <th class="p-4">Module</th>
                        <th class="p-4">IP Address</th>
                        <th class="p-4">Sanitized Event Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-emerald-900/60 text-gray-300">
                    @forelse($logs as $log)
                    <tr class="hover:bg-emerald-900/30 transition">
                        <td class="p-4 font-mono text-[11px] text-gray-400">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="p-4 font-bold text-white">{{ $log->user_name ?? 'System' }}</td>
                        <td class="p-4 font-mono text-gold-400 font-semibold">{{ $log->action }}</td>
                        <td class="p-4 uppercase text-[10px] font-bold text-emerald-300">{{ $log->module }}</td>
                        <td class="p-4 font-mono text-gray-400">{{ $log->ip_address }}</td>
                        <td class="p-4 font-mono text-[10px] text-gray-300 max-w-xs truncate" title="{{ json_encode($log->details) }}">
                            {{ json_encode($log->details) }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-400">No activity logs recorded yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-emerald-900/80">
            {{ $logs->links() }}
        </div>
    </div>

</div>
@endsection

