<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use App\Models\Order;
use App\Models\AdminAuditLog;
use App\Services\QrMenuService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminTableController extends Controller
{
    protected QrMenuService $qrService;

    public function __construct(QrMenuService $qrService)
    {
        $this->qrService = $qrService;
    }

    /**
     * Visual Table Management & QR Code Overview
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $area = $request->query('area');
        $search = $request->query('search');

        $query = RestaurantTable::with(['qrCode', 'activeOrders.items']);

        if ($status) {
            $query->where('status', $status);
        }

        if ($area) {
            $query->where('seating_area', $area);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('table_number', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('seating_area', 'like', "%{$search}%");
            });
        }

        $tables = $query->orderBy('table_number')->get();

        // Calculate KPI Statistics
        $totalTables = RestaurantTable::count();
        $availableTables = RestaurantTable::where('status', 'available')->where('is_active', true)->count();
        $occupiedTables = RestaurantTable::where('status', 'occupied')->count();
        
        // Orders today
        $todayOrdersQuery = Order::whereDate('created_at', today());
        $totalOrdersToday = (clone $todayOrdersQuery)->count();
        $pendingOrders = Order::whereIn('order_status', ['pending', 'accepted', 'preparing'])->count();
        $completedOrdersToday = (clone $todayOrdersQuery)->whereIn('order_status', ['completed', 'delivered'])->count();
        $totalSalesToday = (clone $todayOrdersQuery)->where('payment_status', 'paid')->sum('total_amount');

        // Seating areas for filtering
        $seatingAreas = RestaurantTable::select('seating_area')->distinct()->pluck('seating_area');

        // Generate SVG previews for tables
        $tableQrs = [];
        foreach ($tables as $t) {
            $tableQrs[$t->id] = $this->qrService->generateSvg($t->qr_url, 180);
        }

        return view('admin.tables.index', compact(
            'tables',
            'tableQrs',
            'totalTables',
            'availableTables',
            'occupiedTables',
            'totalOrdersToday',
            'pendingOrders',
            'completedOrdersToday',
            'totalSalesToday',
            'seatingAreas',
            'status',
            'area',
            'search'
        ));
    }

    /**
     * Create single restaurant table with auto QR code
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'table_number' => 'required|string|max:50|unique:restaurant_tables,table_number',
            'name' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1|max:50',
            'seating_area' => 'required|string|max:100',
        ]);

        $table = RestaurantTable::create([
            'table_number' => $validated['table_number'],
            'name' => $validated['name'] ?? ('Table ' . $validated['table_number']),
            'capacity' => $validated['capacity'],
            'seating_area' => $validated['seating_area'],
            'status' => 'available',
            'is_active' => true,
            'qr_token' => 'tbl_' . Str::lower(Str::random(12)),
        ]);

        $table->ensureQrCode();

        AdminAuditLog::record('created_table', 'tables', [
            'table_number' => $table->table_number,
            'token' => $table->qr_token,
        ]);

        return redirect()->back()->with('success', "Table {$table->table_number} and unique QR code created successfully.");
    }

    /**
     * Batch generate tables (e.g., Table 01 through Table 20)
     */
    public function batchStore(Request $request)
    {
        $validated = $request->validate([
            'prefix' => 'nullable|string|max:20',
            'start_num' => 'required|integer|min:1|max:999',
            'end_num' => 'required|integer|min:1|max:999|gte:start_num',
            'capacity' => 'required|integer|min:1|max:50',
            'seating_area' => 'required|string|max:100',
        ]);

        $prefix = $validated['prefix'] ?? '';
        $start = (int) $validated['start_num'];
        $end = (int) $validated['end_num'];
        $count = 0;

        DB::transaction(function () use ($prefix, $start, $end, $validated, &$count) {
            for ($i = $start; $i <= $end; $i++) {
                $numStr = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
                $tableNumber = $prefix ? "{$prefix}{$numStr}" : $numStr;

                if (!RestaurantTable::where('table_number', $tableNumber)->exists()) {
                    $table = RestaurantTable::create([
                        'table_number' => $tableNumber,
                        'name' => "Table {$tableNumber}",
                        'capacity' => $validated['capacity'],
                        'seating_area' => $validated['seating_area'],
                        'status' => 'available',
                        'is_active' => true,
                        'qr_token' => 'tbl_' . Str::lower(Str::random(12)),
                    ]);
                    $table->ensureQrCode();
                    $count++;
                }
            }
        });

        AdminAuditLog::record('batch_created_tables', 'tables', ['count' => $count]);

        return redirect()->back()->with('success', "Successfully generated {$count} new restaurant tables with unique QR codes.");
    }

    /**
     * Update table details
     */
    public function update(Request $request, int $id)
    {
        $table = RestaurantTable::findOrFail($id);

        $validated = $request->validate([
            'table_number' => "required|string|max:50|unique:restaurant_tables,table_number,{$id}",
            'name' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1|max:50',
            'seating_area' => 'required|string|max:100',
            'status' => 'required|in:available,occupied,reserved',
            'is_active' => 'nullable|boolean',
        ]);

        $table->update([
            'table_number' => $validated['table_number'],
            'name' => $validated['name'],
            'capacity' => $validated['capacity'],
            'seating_area' => $validated['seating_area'],
            'status' => $validated['status'],
            'is_active' => $request->boolean('is_active'),
        ]);

        $table->ensureQrCode();

        AdminAuditLog::record('updated_table', 'tables', ['table_number' => $table->table_number]);

        return redirect()->back()->with('success', "Table {$table->table_number} updated.");
    }

    /**
     * Regenerate unique secure token & QR code
     */
    public function regenerateQr(int $id)
    {
        $table = RestaurantTable::findOrFail($id);
        $oldToken = $table->qr_token;
        $newToken = $table->regenerateQrToken();

        AdminAuditLog::record('regenerated_qr_token', 'tables', [
            'table_number' => $table->table_number,
            'old_token' => $oldToken,
            'new_token' => $newToken,
        ]);

        return redirect()->back()->with('success', "New unique QR code generated for Table {$table->table_number}.");
    }

    /**
     * Toggle table availability status
     */
    public function toggleStatus(Request $request, int $id)
    {
        $table = RestaurantTable::findOrFail($id);
        $newStatus = $request->input('status');

        if (in_array($newStatus, ['available', 'occupied', 'reserved'])) {
            $table->update(['status' => $newStatus]);
            return response()->json(['success' => true, 'status' => $newStatus]);
        }

        $nextStatus = $table->status === 'available' ? 'occupied' : 'available';
        $table->update(['status' => $nextStatus]);

        return redirect()->back()->with('success', "Table {$table->table_number} status updated to {$nextStatus}.");
    }

    /**
     * Toggle table active state
     */
    public function toggleActive(int $id)
    {
        $table = RestaurantTable::findOrFail($id);
        $table->is_active = !$table->is_active;
        $table->save();

        if ($table->qrCode) {
            $table->qrCode->update(['is_active' => $table->is_active]);
        }

        return redirect()->back()->with('success', "Table {$table->table_number} " . ($table->is_active ? 'activated' : 'deactivated') . '.');
    }

    /**
     * Delete table
     */
    public function destroy(int $id)
    {
        $table = RestaurantTable::findOrFail($id);
        $number = $table->table_number;

        if ($table->qrCode) {
            $table->qrCode->delete();
        }

        $table->delete();

        AdminAuditLog::record('deleted_table', 'tables', ['table_number' => $number]);

        return redirect()->back()->with('success', "Table {$number} deleted successfully.");
    }

    /**
     * Download high-resolution PNG with centered gold logo
     */
    public function downloadPng(int $id)
    {
        $table = RestaurantTable::findOrFail($id);
        $pngData = $this->qrService->generatePngWithLogo($table->qr_url, 800);

        $filename = "AURA_Table_{$table->table_number}_QR.png";

        return response($pngData, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Single Table Printable Standee / Tent Card
     */
    public function standee(int $id)
    {
        $table = RestaurantTable::with('qrCode')->findOrFail($id);
        $svgQr = $this->qrService->generateSvg($table->qr_url, 260);

        return view('admin.tables.standee', compact('table', 'svgQr'));
    }

    /**
     * Multi-Table Printable Sheet / PDF View (Prints all table QR cards on a neat sheet)
     */
    public function printAll()
    {
        $tables = RestaurantTable::where('is_active', true)->orderBy('table_number')->get();
        $tableQrs = [];

        foreach ($tables as $t) {
            $tableQrs[$t->id] = $this->qrService->generateSvg($t->qr_url, 200);
        }

        return view('admin.tables.print-all', compact('tables', 'tableQrs'));
    }
}

