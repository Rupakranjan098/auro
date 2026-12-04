<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $taxRate = 0.05; // 5% GST
        $taxAmount = round($subtotal * $taxRate, 2);
        $total = $subtotal + $taxAmount;

        return view('pages.cart', compact('cart', 'subtotal', 'taxAmount', 'total'));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'nullable|integer|min:1|max:20',
        ]);

        $item = MenuItem::findOrFail($validated['menu_item_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        $cart = session()->get('cart', []);

        if (isset($cart[$item->id])) {
            $cart[$item->id]['quantity'] += $quantity;
        } else {
            $cart[$item->id] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->effective_price,
                'quantity' => $quantity,
                'image' => $item->image,
                'dietary_type' => $item->dietary_type,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => "{$item->name} added to your order.",
            'cartCount' => array_sum(array_column($cart, 'quantity')),
            'cart' => $cart,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
            'quantity' => 'required|integer|min:0|max:50',
        ]);

        $cart = session()->get('cart', []);
        $id = $validated['id'];

        if ($validated['quantity'] <= 0) {
            unset($cart[$id]);
        } elseif (isset($cart[$id])) {
            $cart[$id]['quantity'] = $validated['quantity'];
        }

        session()->put('cart', $cart);

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $tax = round($subtotal * 0.05, 2);

        return response()->json([
            'success' => true,
            'cartCount' => array_sum(array_column($cart, 'quantity')),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $subtotal + $tax,
        ]);
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([
            'id' => 'required|integer',
        ]);

        $cart = session()->get('cart', []);
        if (isset($cart[$validated['id']])) {
            unset($cart[$validated['id']]);
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->back()->with('success', 'Cart cleared.');
    }
}

