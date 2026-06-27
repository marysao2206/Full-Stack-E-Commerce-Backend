<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->with('items.product')->latest()->get();
        return response()->json($orders);
    }

    public function show(Request $request, $id)
    {
        $order = $request->user()->orders()->with('items.product')->findOrFail($id);
        return response()->json($order);
    }

    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string|in:credit_card,paypal,cash_on_delivery',
        ]);

        $user = $request->user();
        $cart = $user->cart()->with('category')->get();

        if ($cart->isEmpty()) {
            return response()->json([
                'message' => 'Cart is empty'
            ], 422);
        }

        $total = $cart->sum(function($item) {
            return $item->pivot->quantity * $item->price;
        });

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-' . strtoupper(Str::random(10)),
            'total_amount' => $total,
            'shipping_address' => $request->shipping_address,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->id,
                'quantity' => $item->pivot->quantity,
                'price' => $item->price,
            ]);

            // Decrease stock
            $product = $item;
            $product->stock -= $item->pivot->quantity;
            $product->save();
        }

        // Clear cart
        $user->cart()->detach();

        return response()->json([
            'message' => 'Order placed successfully',
            'order' => $order->load('items.product')
        ], 201);
    }
}