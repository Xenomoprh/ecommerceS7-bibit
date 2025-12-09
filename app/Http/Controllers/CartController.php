<?php

namespace App\Http\Controllers;

use App\Helpers\CartHelper;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = CartHelper::getCart();
        $total = CartHelper::getTotal();

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $result = CartHelper::addToCart($validated['product_id'], $validated['quantity']);

        if ($result['success']) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => $result['message'],
                    'count' => CartHelper::getCount(),
                ]);
            }
            return back()->with('success', $result['message']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 422);
        }

        return back()->with('error', $result['message']);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $result = CartHelper::updateQuantity($id, $validated['quantity']);

        if ($result['success']) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'quantity' => $result['quantity'],
                    'subtotal' => $result['subtotal'],
                    'total' => $result['total'],
                    'message' => $result['message'],
                ]);
            }
            return back()->with('success', $result['message']);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => $result['message'],
            ], 422);
        }

        return back()->with('error', $result['message']);
    }

    public function destroy(string $id, Request $request)
    {
        $result = CartHelper::removeFromCart($id);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'total' => $result['total'],
                'message' => $result['message'],
            ]);
        }

        return back()->with('success', $result['message']);
    }
}
