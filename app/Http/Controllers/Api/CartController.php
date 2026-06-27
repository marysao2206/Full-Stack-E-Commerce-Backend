<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->user()->cart()->with('category')->get();
        $total = $cart->sum(function($item) {
            return $item->pivot->quantity * $item->price;
        });

        return response()->json([
            'items' => $cart,
            'total' => $total,
        ]);
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'sometimes|integer|min:1'
        ]);

        $user = $request->user();
        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;

        $cartItem = $user->cart()->where('product_id', $productId)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->pivot->quantity + $quantity;
            $user->cart()->updateExistingPivot($productId, [
                'quantity' => $newQuantity
            ]);
        } else {
            $user->cart()->attach($productId, ['quantity' => $quantity]);
        }

        return response()->json([
            'message' => 'Product added to cart'
        ]);
    }

    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $user = $request->user();
        $user->cart()->updateExistingPivot($productId, [
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'message' => 'Cart updated'
        ]);
    }

    public function remove(Request $request, $productId)
    {
        $user = $request->user();
        $user->cart()->detach($productId);

        return response()->json([
            'message' => 'Product removed from cart'
        ]);
    }

    public function clear(Request $request)
    {
        $user = $request->user();
        $user->cart()->detach();

        return response()->json([
            'message' => 'Cart cleared'
        ]);
    }
}