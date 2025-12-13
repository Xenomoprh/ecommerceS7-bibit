<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function show($orderId)
    {
        $order = Order::where('user_id', auth()->id())
                      ->with(['items.product.category', 'payment', 'user'])
                      ->findOrFail($orderId);
        
        $payment = $order->payment;

        return view('payment.show', compact('order', 'payment'));
    }

    public function store(Request $request, $orderId)
    {
        $order = Order::where('user_id', auth()->id())
                      ->with('payment')
                      ->findOrFail($orderId);

        $payment = $order->payment;

        if (!$payment) {
            return back()->with('error', 'Pembayaran tidak ditemukan!');
        }

        $validated = $request->validate([
            'transfer_id' => 'required|string|max:50',
        ]);

        // Update payment dengan ID transfer
        $payment->update([
            'transfer_id' => $validated['transfer_id'],
            'status' => 'pending', // Menunggu konfirmasi dari admin
        ]);

        // Update order status ke pending payment
        $order->update(['status' => 'pending']);

        return redirect()->route('payment.confirm', $payment->id)
                        ->with('success', 'Data transfer diterima! Menunggu konfirmasi dari admin.');
    }

    public function confirm($paymentId)
    {
        $payment = Payment::with(['order.user', 'order.items.product'])->findOrFail($paymentId);
        
        // Check if user is owner of order
        if ($payment->order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('payment.confirm', compact('payment'));
    }

    // Admin methods
    public function adminUpdateStatus(Request $request, $paymentId)
    {
        $payment = Payment::with(['order.user', 'order.items.product'])->findOrFail($paymentId);

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,failed',
            'notes' => 'nullable|string|max:500',
        ]);

        $previousStatus = $payment->status;
        
        // Update payment status
        $payment->update([
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ]);

        // Update order status based on payment status
        if ($validated['status'] === 'confirmed') {
            $payment->order->update(['status' => 'paid']);
            $message = 'Status pembayaran berhasil diubah menjadi CONFIRMED dan order status menjadi PAID.';
        } elseif ($validated['status'] === 'failed') {
            $payment->order->update(['status' => 'cancelled']);
            $message = 'Status pembayaran berhasil diubah menjadi FAILED dan order status menjadi CANCELLED.';
        } else {
            $message = 'Status pembayaran berhasil diubah menjadi PENDING.';
        }

        return redirect()->back()->with('success', $message);
    }
}
