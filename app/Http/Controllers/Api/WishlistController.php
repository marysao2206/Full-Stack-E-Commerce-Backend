<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $wishlist = $request->user()->wishlist()->with('category')->get();
        return response()->json($wishlist);
    }

    public function add(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);
        $user = $request->user();

        if ($user->wishlist()->where('product_id', $productId)->exists()) {
            return response()->json([
                'message' => 'Product already in wishlist'
            ], 422);
        }

        $user->wishlist()->attach($productId);

        return response()->json([
            'message' => 'Product added to wishlist'
        ]);
    }

    public function remove(Request $request, $productId)
    {
        $user = $request->user();
        $user->wishlist()->detach($productId);

        return response()->json([
            'message' => 'Product removed from wishlist'
        ]);
    }

    public function check(Request $request, $productId)
    {
        $user = $request->user();
        $exists = $user->wishlist()->where('product_id', $productId)->exists();

        return response()->json(['in_wishlist' => $exists]);
    }
}