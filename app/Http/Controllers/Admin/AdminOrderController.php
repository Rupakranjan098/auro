<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RestaurantTable;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    /**
     * Standard Orders List
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $paymentStatus = $request->query('payment_status');
        $orderType = $request->query('order_type');
        $tableNumber = $request->query('table');
        $search = $request->query('search');

        $query = Order::with(['items.menuItem', 'restaurantTable', 'payments']);

        if ($status) {
            $query->where('order_status', $status);
        }

        if ($paymentStatus) {
            $query->where('payment_status', $paymentStatus);
        }

        if ($orderType) {
            $query->where('order_type', $orderType);
        }

        if ($tableNumber) {
            $query->where('table_number', $tableNumber);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('table_number', 'like', "%{$search}%");
            });
        }

        $orders = $query->latest()->paginate(20)->withQueryString();

        $tables = RestaurantTable::orderBy('table_number')->get();

        return view('admin.orders.index', compact('orders', 'tables', 'status', 'paymentStatus', 'orderType', 'tableNumber', 'search'));
    }

    /**
     * Dedicated Table-Wise Order Dashboard (Grouped by Restaurant Table)
     */
    public function tableOrders(Request $request)
    {
        $date = $request->query('date', today()->toDateString());
        $status = $request->query('status');
        $filterTable = $request->query('table');

        $tablesQuery = RestaurantTable::with(['orders' => function ($q) use ($date, $status) {
            $q->whereDate('created_at', $date)
              ->with('items.menuItem')
              ->latest();

            if ($status) {
                $q->where('order_status', $status);
            }
        }]);

        if ($filterTable) {
            $tablesQuery->where('table_number', $filterTable);
        }

        $tables = $tablesQuery->orderBy('table_number')->get();

        // Statistics
        $totalTableOrdersToday = Order::whereDate('created_at', $date)->whereNotNull('table_number')->count();
        $pendingTableOrders = Order::whereDate('created_at', $date)->whereIn('order_status', ['pending', 'accepted'])->count();
        $preparingTableOrders = Order::whereDate('created_at', $date)->where('order_status', 'preparing')->count();
        $completedTableOrders = Order::whereDate('created_at', $date)->whereIn('order_status', ['served', 'completed'])->count();
        $totalTableRevenueToday = Order::whereDate('created_at', $date)->whereNotNull('table_number')->where('order_status', '!=', 'cancelled')->sum('total_amount');

        $allTablesList = RestaurantTable::orderBy('table_number')->get();

        return view('admin.orders.table-orders', compact(
            'tables',
            'allTablesList',
            'date',
            'status',
            'filterTable',
            'totalTableOrdersToday',
            'pendingTableOrders',
            'preparingTableOrders',
            'completedTableOrders',
            'totalTableRevenueToday'
        ));
    }

    /**
     * Live Polling Endpoint for Real-time Dashboard Updates
     */
    public function liveOrders(Request $request)
    {
        $lastOrderId = (int) $request->query('last_id', 0);
        $date = today()->toDateString();

        $newOrders = Order::whereDate('created_at', $date)
            ->where('id', '>', $lastOrderId)
            ->with(['items', 'restaurantTable'])
            ->latest()
            ->get();

        $pendingCount = Order::whereIn('order_status', ['pending', 'accepted'])->count();
        $preparingCount = Order::where('order_status', 'preparing')->count();
        $readyCount = Order::where('order_status', 'ready')->count();
        $latestId = Order::max('id') ?: 0;

        return response()->json([
            'has_new' => $newOrders->isNotEmpty(),
            'new_count' => $newOrders->count(),
            'latest_id' => $latestId,
            'pending_count' => $pendingCount,
            'preparing_count' => $preparingCount,
            'ready_count' => $readyCount,
            'new_orders' => $newOrders,
        ]);
    }

    /**
     * Order Details
     */
    public function show(int $id)
    {
        $order = Order::with(['items.menuItem', 'payments', 'user', 'restaurantTable'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Update Order Status
     */
    public function updateStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);

        $validated = $request->validate([
            'order_status' => 'required|in:pending,accepted,preparing,ready,served,completed,cancelled,received,delivered',
        ]);

        $oldStatus = $order->order_status;
        $order->order_status = $validated['order_status'];

        // If completed or served and table is associated, check if table should be cleared
        if ($order->restaurantTable && in_array($validated['order_status'], ['completed', 'cancelled'])) {
            $remainingActive = Order::where('restaurant_table_id', $order->restaurant_table_id)
                ->where('id', '!=', $order->id)
                ->whereIn('order_status', ['pending', 'accepted', 'preparing', 'ready', 'served'])
                ->exists();
            
            if (!$remainingActive && $order->restaurantTable->status === 'occupied') {
                $order->restaurantTable->update(['status' => 'available']);
            }
        } elseif ($order->restaurantTable && in_array($validated['order_status'], ['accepted', 'preparing', 'ready'])) {
            $order->restaurantTable->update(['status' => 'occupied']);
        }

        $order->save();

        AdminAuditLog::record('updated_order_status', 'orders', [
            'order_number' => $order->order_number,
            'table' => $order->table_number,
            'old' => $oldStatus,
            'new' => $order->order_status,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'status' => $order->order_status,
                'status_label' => $order->status_label,
            ]);
        }

        return redirect()->back()->with('success', "Order #{$order->order_number} marked as {$order->status_label}.");
    }

    /**
     * Combined Table Bill breakdown (for tables with multiple orders)
     */
    public function tableBill(int $tableId)
    {
        $table = RestaurantTable::findOrFail($tableId);
        $orders = Order::where('restaurant_table_id', $tableId)
            ->whereDate('created_at', today())
            ->where('order_status', '!=', 'cancelled')
            ->with('items')
            ->get();

        $subtotal = $orders->sum('subtotal');
        $taxes = $orders->sum('tax_amount');
        $grandTotal = $orders->sum('total_amount');

        return response()->json([
            'table_number' => $table->table_number,
            'table_name' => $table->display_name,
            'orders_count' => $orders->count(),
            'subtotal' => $subtotal,
            'taxes' => $taxes,
            'grand_total' => $grandTotal,
            'orders' => $orders,
        ]);
    }
}
