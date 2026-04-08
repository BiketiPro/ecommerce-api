<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\MpesaService;

class PaymentController extends Controller
{
    public function pay(Request $request)
{
    $cart = \App\Models\Cart::with('items.product')
        ->where('user_id', Auth::id())
        ->first();

    if (!$cart || $cart->items->isEmpty()) {
        return response()->json(['message' => 'Cart is empty'], 400);
    }

    $total = 0;

    foreach ($cart->items as $item) {
        $total += $item->quantity * $item->product->price;
    }

    // ✅ CREATE ORDER
    $order = \App\Models\Order::create([
        'user_id' => Auth::id(),
        'total' => $total,
        'status' => 'paid' // ✅ ADD THIS
    ]);

    // ✅ SAVE ORDER ITEMS + REDUCE STOCK
    foreach ($cart->items as $item) {
        \App\Models\OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item->product->id,
            'quantity' => $item->quantity,
            'price' => $item->product->price
        ]);

        // reduce stock
        $item->product->decrement('stock', $item->quantity);
    }

    // ✅ CLEAR CART
    $cart->items()->delete();

    return response()->json([
        'message' => 'Order placed successfully',
        'order_id' => $order->id
    ]);
}
}
