<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
                       ->with('items', 'payment')
                       ->orderByDesc('created_at')
                       ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:20',
        ]);

        // Get cart items
        $cartItems = Cart::where('user_id', auth()->id())
                         ->with('product')
                         ->get();

        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Keranjang Anda kosong!');
        }

        // Calculate total
        $totalAmount = $cartItems->sum(function ($item) {
            return $item->product->price * $item->quantity;
        });

        // Generate order number
        $orderNumber = 'ORD-' . time();

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => $orderNumber,
            'total_amount' => $totalAmount,
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'status' => 'pending',
        ]);

        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'price' => $item->product->price,
            ]);
        }

        // Create payment record
        Payment::create([
            'order_id' => $order->id,
            'amount' => $totalAmount,
            'method' => 'dana_transfer',
            'status' => 'pending',
        ]);

        // Clear cart
        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('payment.show', $order->id)
                        ->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    public function show(string $id)
    {
        $order = Order::where('user_id', auth()->id())
                      ->with('items', 'payment')
                      ->findOrFail($id);

        return view('orders.show', compact('order'));
    }

    // Admin methods
    public function adminIndex(Request $request)
    {
        $query = Order::with('user', 'items', 'payment');

        // Search by order number or customer name/email
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->input('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->input('date_to'));
        }

        $orders = $query->orderByDesc('created_at')->paginate(15);

        return view('admin.orders.index', compact('orders'));
    }

    public function adminShow(Order $order)
    {
        $order->load('user', 'items', 'payment');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,paid,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diubah menjadi: ' . $validated['status']);
    }

    public function updateShipping(Request $request, Order $order)
    {
        \Log::info('updateShipping called with order id: ' . $order->id);
        \Log::info('Request data: ' . json_encode($request->all()));
        
        $validated = $request->validate([
            'shipping_courier' => 'required|in:JNT,JNE,Pos Indonesia,SiCepat',
            'shipping_tracking_number' => 'required|string|max:100',
        ]);

        \Log::info('Validation passed, updating order...');

        $order->update([
            'shipping_courier' => $validated['shipping_courier'],
            'shipping_tracking_number' => $validated['shipping_tracking_number'],
            'shipped_at' => now(),
        ]);

        \Log::info('Order updated successfully!');

        return redirect()->back()->with('success', 'Informasi pengiriman berhasil disimpan! Pengiriman bersama ' . $validated['shipping_courier']);
    }
}
