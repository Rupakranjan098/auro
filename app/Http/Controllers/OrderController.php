<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use App\Models\RestaurantTable;
use App\Models\PaymentGateway;
use App\Models\AdminAuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function checkout()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu')->with('info', 'Your cart is empty. Please select some delicacies from our menu.');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $taxRate = 0.05;
        $taxAmount = round($subtotal * $taxRate, 2);
        $deliveryFee = 50.00;
        $activeGateways = PaymentGateway::where('is_active', true)->get();
        $defaultGateway = PaymentGateway::where('is_default', true)->where('is_active', true)->first()
            ?? $activeGateways->first();

        return view('pages.checkout', compact('cart', 'subtotal', 'taxAmount', 'deliveryFee', 'activeGateways', 'defaultGateway'));
    }

    /**
     * Standard Online Checkout Order Placement
     */
    public function placeOrder(Request $request)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return response()->json(['success' => false, 'message' => 'Cart is empty.'], 400);
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'customer_email' => 'nullable|email|max:150',
            'customer_phone' => 'required|string|max:20',
            'order_type' => 'required|in:dine-in,takeaway,delivery',
            'table_number' => 'required_if:order_type,dine-in|nullable|string|max:20',
            'delivery_address' => 'required_if:order_type,delivery|nullable|string|max:500',
            'delivery_city' => 'nullable|string|max:100',
            'delivery_pincode' => 'nullable|string|max:10',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string|max:500',
        ]);

        // Secure Server-side Price Calculation (Never Trust Frontend Prices)
        $subtotal = 0;
        $verifiedItems = [];

        foreach ($cart as $item) {
            $menuItem = MenuItem::where('id', $item['id'])->where('is_available', true)->first();
            if (!$menuItem) {
                return response()->json(['success' => false, 'message' => "Item '{$item['name']}' is currently unavailable."], 422);
            }

            $effectivePrice = (float) $menuItem->effective_price;
            $qty = max(1, (int) $item['quantity']);
            $lineTotal = $effectivePrice * $qty;
            $subtotal += $lineTotal;

            $verifiedItems[] = [
                'menu_item_id' => $menuItem->id,
                'name' => $menuItem->name,
                'price' => $effectivePrice,
                'quantity' => $qty,
                'subtotal' => $lineTotal,
                'instructions' => $item['instructions'] ?? null,
            ];
        }

        $taxAmount = round($subtotal * 0.05, 2);
        $deliveryFee = ($validated['order_type'] === 'delivery') ? 50.00 : 0.00;
        $totalAmount = $subtotal + $taxAmount + $deliveryFee;

        // Associate table if dine-in
        $restaurantTable = null;
        if (!empty($validated['table_number'])) {
            $restaurantTable = RestaurantTable::where('table_number', $validated['table_number'])->first();
        }

        $order = DB::transaction(function () use ($validated, $verifiedItems, $subtotal, $taxAmount, $deliveryFee, $totalAmount, $restaurantTable) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'restaurant_table_id' => $restaurantTable?->id,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_phone' => $validated['customer_phone'],
                'order_type' => $validated['order_type'],
                'table_number' => $validated['table_number'] ?? null,
                'delivery_address' => $validated['delivery_address'] ?? null,
                'delivery_city' => $validated['delivery_city'] ?? null,
                'delivery_pincode' => $validated['delivery_pincode'] ?? null,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $totalAmount,
                'payment_status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'order_status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($verifiedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['menu_item_id'],
                    'item_name' => $item['name'],
                    'item_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                    'special_instructions' => $item['instructions'],
                ]);
            }

            if ($restaurantTable) {
                $restaurantTable->update(['status' => 'occupied']);
            }

            return $order;
        });

        session()->forget('cart');

        if ($validated['payment_method'] === 'cod' || $validated['payment_method'] === 'pay-at-counter') {
            return response()->json([
                'success' => true,
                'redirect' => route('order.confirmation', ['orderNumber' => $order->order_number]),
            ]);
        }

        return response()->json([
            'success' => true,
            'redirect' => route('payment.initiate', ['order_id' => $order->id, 'gateway' => $validated['payment_method']]),
        ]);
    }

    /**
     * Dedicated Table QR Direct Order Placement
     * Called from digital menu when customer orders at their table
     */
    public function placeTableOrder(Request $request)
    {
        $validated = $request->validate([
            'table_token' => 'required|string|max:64',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1|max:50',
            'items.*.instructions' => 'nullable|string|max:255',
            'customer_name' => 'nullable|string|max:100',
            'customer_phone' => 'nullable|string|max:20',
            'special_instructions' => 'nullable|string|max:500',
        ]);

        // 1. Verify Table Token in MySQL
        $table = RestaurantTable::where('qr_token', $validated['table_token'])
            ->where('is_active', true)
            ->first();

        if (!$table) {
            // Fallback check by table_number
            $table = RestaurantTable::where('table_number', $validated['table_token'])
                ->where('is_active', true)
                ->first();
        }

        if (!$table) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or deactivated table session. Please re-scan your table QR code.',
            ], 403);
        }

        // 2. Server-side Recalculate Prices from MySQL Database
        $subtotal = 0;
        $orderItemsData = [];

        foreach ($validated['items'] as $itemInput) {
            $dish = MenuItem::where('id', $itemInput['id'])->where('is_available', true)->first();
            if (!$dish) {
                return response()->json([
                    'success' => false,
                    'message' => "A selected culinary item is currently out of stock. Please review your order.",
                ], 422);
            }

            $price = (float) $dish->effective_price;
            $qty = (int) $itemInput['quantity'];
            $lineSubtotal = $price * $qty;
            $subtotal += $lineSubtotal;

            $orderItemsData[] = [
                'menu_item_id' => $dish->id,
                'item_name' => $dish->name,
                'item_price' => $price,
                'quantity' => $qty,
                'subtotal' => $lineSubtotal,
                'special_instructions' => $itemInput['instructions'] ?? null,
            ];
        }

        $taxAmount = round($subtotal * 0.05, 2); // 5% GST
        $totalAmount = $subtotal + $taxAmount;

        $guestName = $validated['customer_name'] ?? ('Guest Table ' . $table->table_number);
        $guestPhone = $validated['customer_phone'] ?? 'Dine-In Customer';

        // 3. Create Order Record in MySQL
        $order = DB::transaction(function () use ($table, $guestName, $guestPhone, $subtotal, $taxAmount, $totalAmount, $validated, $orderItemsData) {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'restaurant_table_id' => $table->id,
                'table_number' => $table->table_number,
                'customer_name' => $guestName,
                'customer_phone' => $guestPhone,
                'order_type' => 'dine-in',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'delivery_fee' => 0.00,
                'total_amount' => $totalAmount,
                'payment_status' => 'pending',
                'payment_method' => 'pay-at-counter',
                'order_status' => 'pending',
                'notes' => $validated['special_instructions'] ?? null,
            ]);

            foreach ($orderItemsData as $item) {
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
            }

            $table->update(['status' => 'occupied']);

            return $order;
        });

        session()->forget('cart');

        return response()->json([
            'success' => true,
            'order_number' => $order->order_number,
            'order_id' => $order->id,
            'table_number' => $table->table_number,
            'table_name' => $table->display_name,
            'total_amount' => number_format($order->total_amount, 2),
            'message' => "Order #{$order->order_number} received! Our kitchen has started preparing your order.",
            'redirect' => route('order.confirmation', ['orderNumber' => $order->order_number]),
        ]);
    }

    public function confirmation(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->with(['items.menuItem', 'restaurantTable', 'payments'])->firstOrFail();
        return view('pages.order-confirmation', compact('order'));
    }

    public function status(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        return response()->json([
            'order_number' => $order->order_number,
            'status' => $order->order_status,
            'status_label' => $order->status_label,
            'updated_at' => $order->updated_at->diffForHumans(),
        ]);
    }

    public function track(Request $request)
    {
        $orderNumber = $request->query('order');
        $order = null;
        if ($orderNumber) {
            $order = Order::where('order_number', $orderNumber)->with(['items.menuItem', 'restaurantTable', 'payments'])->first();
        }
        return view('pages.track-order', compact('order', 'orderNumber'));
    }
}
