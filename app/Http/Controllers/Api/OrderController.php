<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('items.product')
            ->where('user_id', Auth::id());

        // ✅ FILTER BY STATUS (if provided)
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'message' => 'No orders found',
                'orders' => []
            ]);
        }

        $data = [];

        foreach ($orders as $order) {

            $items = [];

            foreach ($order->items as $item) {
                $items[] = [
                    'product' => $item->product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->price * $item->quantity
                ];
            }

            $data[] = [
                'order_id' => $order->id,
                'status' => $order->status,
                'total' => $order->total,
                'date' => $order->created_at->format('Y-m-d H:i:s'),
                'items' => $items
            ];
        }

        return response()->json([
            'message' => 'Orders retrieved successfully',
            'orders' => $data
        ]);
    }

    public function adminIndex()
    {
        $orders = Order::with('items.product')
            ->latest()
            ->get();

        if ($orders->isEmpty()) {
            return response()->json([
                'message' => 'No orders found',
                'orders' => []
            ]);
        }

        $data = [];

        foreach ($orders as $order) {

            $items = [];

            foreach ($order->items as $item) {
                $items[] = [
                    'product' => $item->product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->price * $item->quantity
                ];
            }

            $data[] = [
                'order_id' => $order->id,
                'user_id' => $order->user_id, // ✅ important
                'status' => $order->status,
                'total' => $order->total,
                'date' => $order->created_at->format('Y-m-d H:i:s'),
                'items' => $items
            ];
        }

        return response()->json([
            'message' => 'All orders retrieved',
            'orders' => $data
        ]);
    }

    public function show($id)
    {
        $order = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order not found'
            ], 404);
        }

        $items = [];

        foreach ($order->items as $item) {
            $items[] = [
                'product' => $item->product->name,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->price * $item->quantity
            ];
        }

        return response()->json([
            'message' => 'Order retrieved successfully',
            'order' => [
                'order_id' => $order->id,
                'status' => $order->status,
                'total' => $order->total,
                'date' => $order->created_at->format('Y-m-d H:i:s'),
                'items' => $items
            ]
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,delivered'
        ]);

        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->status = $request->status;
        $order->save();

        return response()->json([
            'message' => 'Order status updated successfully',
            'order' => $order
        ]);
    }

    public function dashboard()
{
    $totalOrders = \App\Models\Order::count();

    $totalRevenue = \App\Models\Order::whereIn('status', ['paid', 'shipped', 'delivered'])
        ->sum('total');

    $pending = \App\Models\Order::where('status', 'pending')->count();
    $paid = \App\Models\Order::where('status', 'paid')->count();
    $shipped = \App\Models\Order::where('status', 'shipped')->count();
    $delivered = \App\Models\Order::where('status', 'delivered')->count();

    return response()->json([
        'message' => 'Dashboard data retrieved successfully',
        'data' => [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'status_breakdown' => [
                'pending' => $pending,
                'paid' => $paid,
                'shipped' => $shipped,
                'delivered' => $delivered
            ]
        ]
    ]);
}
}