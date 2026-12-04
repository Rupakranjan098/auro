<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPosController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('sort_order')
            ->with(['menuItems' => function ($q) {
                $q->where('is_available', true)->orderBy('name');
            }])
            ->get();

        $tables = RestaurantTable::where('is_active', true)
            ->orderBy('table_number')
            ->get();

        $recentOrders = Order::with('items')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.pos.index', compact('categories', 'tables', 'recentOrders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_type' => 'required|in:dine-in,takeaway,delivery',
            'restaurant_table_id' => 'nullable|exists:restaurant_tables,id',
            'customer_name' => 'nullable|string|max:120',
            'customer_phone' => 'nullable|string|max:30',
            'payment_method' => 'required|in:cash,upi,card,pending',
            'discount_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.quantity' => 'required|integer|min:1|max:99',
        ]);

        if ($validated['order_type'] === 'dine-in' && empty($validated['restaurant_table_id'])) {
            return response()->json([
                'success' => false,
                'message' => 'Please select a table for Dine-In orders.',
            ], 422);
        }

        $order = DB::transaction(function () use ($validated) {
            $subtotal = 0;
            $orderItemsData = [];

            foreach ($validated['items'] as $cartItem) {
                $menuItem = MenuItem::findOrFail($cartItem['id']);
                $qty = (int) $cartItem['quantity'];
                $lineTotal = (float) $menuItem->price * $qty;
                $subtotal += $lineTotal;

                $orderItemsData[] = [
                    'menu_item_id' => $menuItem->id,
                    'item_name' => $menuItem->name,
                    'item_price' => $menuItem->price,
                    'quantity' => $qty,
                    'subtotal' => $lineTotal,
                ];
            }

            $discount = min((float) ($validated['discount_amount'] ?? 0), $subtotal);
            $taxableAmount = max(0, $subtotal - $discount);
            $taxAmount = round($taxableAmount * 0.05, 2); // 5% GST
            $totalAmount = round($taxableAmount + $taxAmount, 2);

            $table = null;
            if (!empty($validated['restaurant_table_id'])) {
                $table = RestaurantTable::find($validated['restaurant_table_id']);
            }

            $isPaid = $validated['payment_method'] !== 'pending';
            $orderStatus = $validated['order_type'] === 'takeaway' && $isPaid ? 'completed' : 'accepted';

            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'restaurant_table_id' => $table?->id,
                'table_number' => $table?->table_number,
                'customer_name' => $validated['customer_name'] ?: ($table ? 'Table ' . $table->table_number . ' Guest' : 'Walk-in Guest'),
                'customer_phone' => $validated['customer_phone'] ?? '',
                'order_type' => $validated['order_type'],
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'delivery_fee' => 0,
                'discount_amount' => $discount,
                'total_amount' => $totalAmount,
                'payment_status' => $isPaid ? 'paid' : 'pending',
                'payment_method' => $validated['payment_method'] === 'pending' ? 'cash' : $validated['payment_method'],
                'order_status' => $orderStatus,
                'notes' => $validated['notes'] ?? 'POS Order',
            ]);

            foreach ($orderItemsData as $itemData) {
                $order->items()->create($itemData);
            }

            if ($isPaid) {
                Payment::create([
                    'user_id' => auth()->id(),
                    'order_id' => $order->id,
                    'transaction_id' => Payment::generateTransactionId('POS'),
                    'gateway' => 'pos_counter',
                    'payment_method' => $validated['payment_method'],
                    'amount' => $totalAmount,
                    'currency' => 'INR',
                    'status' => 'successful',
                    'paid_at' => now(),
                ]);
            }

            if ($table && $validated['order_type'] === 'dine-in') {
                $table->update(['status' => 'occupied']);
            }

            return $order;
        });

        return response()->json([
            'success' => true,
            'message' => 'Order ' . $order->order_number . ' created successfully.',
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'total_amount' => number_format((float) $order->total_amount, 2),
                'receipt_url' => route('admin.pos.receipt', $order->id),
            ],
        ]);
    }

    public function receipt($id)
    {
        $order = Order::with(['items', 'restaurantTable'])->findOrFail($id);

        return view('admin.pos.receipt', compact('order'));
    }
}
