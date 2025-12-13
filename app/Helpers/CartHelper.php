<?php

namespace App\Helpers;

use App\Models\Product;

class CartHelper
{
    public static function getCart()
    {
        $sessionCart = session()->get('cart', []);
        $cartItems = [];
        
        if (empty($sessionCart)) {
            return $cartItems;
        }
        
        // Eager load dengan array of IDs untuk avoid N+1
        $products = Product::with(['category', 'images'])
                           ->whereIn('id', array_keys($sessionCart))
                           ->keyBy('id')
                           ->get();
        
        foreach ($sessionCart as $productId => $quantity) {
            if (isset($products[$productId])) {
                $product = $products[$productId];
                $cartItems[] = [
                    'product_id' => $productId,
                    'product' => $product,
                    'quantity' => $quantity,
                    'subtotal' => $product->price * $quantity,
                ];
            }
        }
        
        return $cartItems;
    }
    
    public static function addToCart($productId, $quantity = 1)
    {
        $product = Product::with('category')->findOrFail($productId);
        
        if ($product->stock < $quantity) {
            return ['success' => false, 'message' => 'Stok tidak cukup!'];
        }
        
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            if ($cart[$productId] + $quantity > $product->stock) {
                return ['success' => false, 'message' => 'Stok tidak cukup!'];
            }
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }
        
        session()->put('cart', $cart);
        return ['success' => true, 'message' => 'Produk berhasil ditambahkan ke keranjang!'];
    }
    
    public static function updateQuantity($productId, $quantity)
    {
        $product = Product::findOrFail($productId);
        
        if ($quantity < 1) {
            return ['success' => false, 'message' => 'Jumlah harus minimal 1'];
        }
        
        if ($quantity > $product->stock) {
            return ['success' => false, 'message' => 'Stok tidak cukup!'];
        }
        
        $cart = session()->get('cart', []);
        
        if (!isset($cart[$productId])) {
            return ['success' => false, 'message' => 'Produk tidak ada di keranjang'];
        }
        
        $cart[$productId] = $quantity;
        session()->put('cart', $cart);
        
        $total = self::getTotal();
        
        return [
            'success' => true,
            'quantity' => $quantity,
            'subtotal' => $product->price * $quantity,
            'total' => $total,
            'message' => 'Keranjang berhasil diperbarui!'
        ];
    }
    
    public static function removeFromCart($productId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
        
        $total = self::getTotal();
        
        return [
            'success' => true,
            'total' => $total,
            'message' => 'Produk berhasil dihapus dari keranjang!'
        ];
    }
    
    public static function getTotal()
    {
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach ($cart as $productId => $quantity) {
            $product = Product::findOrFail($productId);
            $total += $product->price * $quantity;
        }
        
        return $total;
    }
    
    public static function getCount()
    {
        $cart = session()->get('cart', []);
        $count = 0;
        
        foreach ($cart as $quantity) {
            $count += $quantity;
        }
        
        return $count;
    }
    
    public static function clearCart()
    {
        session()->forget('cart');
    }
}
