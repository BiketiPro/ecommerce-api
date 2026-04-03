<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // 🔍 Get product
        $product = Product::findOrFail($request->product_id);

        // 🚫 Check stock for new item
        if ($request->quantity > $product->stock) {
            return response()->json([
                'message' => 'Not enough stock available'
            ], 400);
        }

        // 🛒 Get or create cart
        $cart = Cart::firstOrCreate([
            'user_id' => Auth::id()
        ]);

        // 🔍 Check if item already exists in cart
        $item = $cart->items()
            ->where('product_id', $request->product_id)
            ->first();

        if ($item) {
            // ➕ Calculate new quantity
            $newQuantity = $item->quantity + $request->quantity;

            // 🚫 Prevent exceeding stock
            if ($newQuantity > $product->stock) {
                return response()->json([
                    'message' => 'Stock limit exceeded'
                ], 400);
            }

            $item->quantity = $newQuantity;
            $item->save();

        } else {
            // ➕ Create new cart item
            $cart->items()->create([
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }

        return response()->json(['message' => 'Added to cart']);
    }

    public function viewCart()
    {
        $cart = Cart::with('items.product')
            ->where('user_id', Auth::id())
            ->first();

        if (!$cart) {
            return response()->json([
                'items' => [],
                'total' => 0
            ]);
        }

        $items = [];
        $total = 0;

        foreach ($cart->items as $item) {
            $subtotal = $item->quantity * $item->product->price;

            $items[] = [
                'product' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
                'subtotal' => $subtotal
            ];

            $total += $subtotal;
        }

        return response()->json([
            'items' => $items,
            'total' => $total
        ]);
    }

    public function remove($id)
    {
        $item = \App\Models\CartItem::findOrFail($id);
        $item->delete();

        return response()->json(['message' => 'Item removed']);
    }

    public function checkout()
{
    $cart = Cart::with('items.product')
        ->where('user_id', Auth::id())
        ->first();

    // ❌ No cart or empty
    if (!$cart || $cart->items->isEmpty()) {
        return response()->json([
            'message' => 'Cart is empty'
        ], 400);
    }

    $total = 0;

    // 🧾 Create order
    $order = Order::create([
        'user_id' => Auth::id(),
        'total' => 0
    ]);

    foreach ($cart->items as $item) {

        $product = $item->product;

        // 🚫 Check stock again
        if ($item->quantity > $product->stock) {
            return response()->json([
                'message' => $product->name . ' is out of stock'
            ], 400);
        }

        $subtotal = $item->quantity * $product->price;
        $total += $subtotal;

        // 📦 Save order item
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $item->quantity,
            'price' => $product->price
        ]);

        // Reduce stock
        $product->decrement('stock', $item->quantity);
    }

    // Update total
    $order->update(['total' => $total]);

    // Clear cart
    $cart->items()->delete();

    return response()->json([
        'message' => 'Order placed successfully',
        'order_id' => $order->id,
        'total' => $total
    ]);
    }
}
