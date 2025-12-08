@extends('layouts.app')

@section('title', $order->order_number . ' - Cyrus')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <a href="{{ route('orders.index') }}" class="text-green-600 hover:text-green-700 font-bold">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Pesanan
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
        <!-- Order Header -->
        <div class="border-b dark:border-gray-700 pb-6 mb-6">
            <div class="flex justify-between items-center mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $order->order_number }}</h1>
                    <p class="text-gray-600 dark:text-gray-400">{{ $order->created_at->format('d M Y H:i') }}</p>
                </div>
                <span class="inline-block px-4 py-2 rounded-full text-white font-bold text-lg
                    @if($order->status === 'delivered') bg-green-600
                    @elseif($order->status === 'shipped') bg-blue-600
                    @elseif($order->status === 'paid') bg-purple-600
                    @else bg-yellow-600
                    @endif
                ">
                    @if($order->status === 'delivered')
                        <i class="fas fa-check-circle mr-2"></i>Terkirim
                    @elseif($order->status === 'shipped')
                        <i class="fas fa-truck mr-2"></i>Sedang Dikirim
                    @elseif($order->status === 'paid')
                        <i class="fas fa-check mr-2"></i>Terbayar
                    @else
                        <i class="fas fa-hourglass mr-2"></i>Menunggu Pembayaran
                    @endif
                </span>
            </div>
        </div>

        <!-- Order Items -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Item Pesanan</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100 dark:bg-gray-700">
                        <tr>
                            <th class="px-6 py-3 text-left font-bold text-gray-900 dark:text-gray-300">Produk</th>
                            <th class="px-6 py-3 text-center font-bold text-gray-900 dark:text-gray-300">Harga</th>
                            <th class="px-6 py-3 text-center font-bold text-gray-900 dark:text-gray-300">Jumlah</th>
                            <th class="px-6 py-3 text-right font-bold text-gray-900 dark:text-gray-300">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr class="border-b dark:border-gray-700">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 bg-gray-200 dark:bg-gray-700 rounded overflow-hidden">
                                            @if($item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                            @else
                                                <i class="fas fa-image text-gray-400 flex items-center justify-center h-full"></i>
                                            @endif
                                        </div>
                                        <p class="font-bold text-gray-900 dark:text-white">{{ $item->product->name }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center text-gray-900 dark:text-gray-300">
                                    Rp{{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-center text-gray-900 dark:text-gray-300">
                                    {{ $item->quantity }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-gray-900 dark:text-white">
                                    Rp{{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Order Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
            <!-- Shipping Address -->
            <div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                    <i class="fas fa-map-marker-alt text-green-600 mr-2"></i>Alamat Pengiriman
                </h3>
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <p class="font-bold text-gray-900 dark:text-white mb-2">{{ auth()->user()->name }}</p>
                    <p class="text-gray-700 dark:text-gray-300 mb-2">{{ $order->address }}</p>
                    <p class="text-gray-700 dark:text-gray-300">{{ $order->phone }}</p>
                </div>
            </div>

            <!-- Shipping Info -->
            @if($order->shipping_courier)
                <div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                        <i class="fas fa-truck text-blue-600 mr-2"></i>Informasi Pengiriman
                    </h3>
                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 space-y-3">
                        <div>
                            <p class="text-gray-700 dark:text-gray-400 font-bold text-sm mb-1">Ekspedisi</p>
                            <p class="font-bold text-lg text-gray-900 dark:text-white">{{ $order->shipping_courier }}</p>
                        </div>
                        <div>
                            <p class="text-gray-700 dark:text-gray-400 font-bold text-sm mb-1">Nomor Tracking</p>
                            <p class="font-mono text-gray-900 dark:text-white bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded p-2">{{ $order->shipping_tracking_number }}</p>
                        </div>
                        @if($order->shipped_at)
                            <div>
                                <p class="text-gray-700 dark:text-gray-400 font-bold text-sm mb-1">Tanggal Dikirim</p>
                                <p class="text-gray-900 dark:text-gray-300">{{ $order->shipped_at->format('d M Y H:i') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Payment Summary -->
            <div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                    <i class="fas fa-receipt text-green-600 mr-2"></i>Ringkasan Pembayaran
                </h3>
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-700 dark:text-gray-400">Subtotal</span>
                        <span class="font-bold text-gray-900 dark:text-white">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-700 dark:text-gray-400">Ongkir</span>
                        <span class="font-bold text-gray-900 dark:text-white">Gratis</span>
                    </div>
                    <div class="border-t dark:border-gray-600 pt-3 flex justify-between">
                        <span class="font-bold text-gray-900 dark:text-white">Total</span>
                        <span class="text-2xl font-bold text-green-600">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>

                    <!-- Payment Status -->
                    <div class="border-t dark:border-gray-600 pt-3">
                        <p class="text-gray-700 dark:text-gray-400 font-bold mb-2">Status Pembayaran</p>
                        <span class="inline-block px-3 py-1 rounded-full text-white font-bold
                            @if($order->payment->status === 'confirmed') bg-green-600
                            @elseif($order->payment->status === 'pending') bg-yellow-600
                            @else bg-red-600
                            @endif
                        ">
                            @if($order->payment->status === 'confirmed')
                                <i class="fas fa-check-circle mr-2"></i>Terkonfirmasi
                            @elseif($order->payment->status === 'pending')
                                <i class="fas fa-hourglass mr-2"></i>Menunggu Konfirmasi
                            @else
                                <i class="fas fa-times-circle mr-2"></i>Gagal
                            @endif
                        </span>
                    </div>

                    @if($order->payment->transfer_id)
                        <div class="border-t dark:border-gray-600 pt-3">
                            <p class="text-gray-700 dark:text-gray-400 font-bold mb-1">ID Transfer</p>
                            <p class="text-gray-900 dark:text-gray-300 font-mono">{{ $order->payment->transfer_id }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-4">
            @if($order->status === 'pending' && $order->payment->status !== 'confirmed')
                <a href="{{ route('payment.show', $order->id) }}" class="flex-1 bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 text-center transition">
                    <i class="fas fa-credit-card mr-2"></i>Lanjutkan Pembayaran
                </a>
            @endif
            <a href="{{ route('home') }}" class="flex-1 bg-blue-600 text-white font-bold py-3 rounded-lg hover:bg-blue-700 text-center transition">
                <i class="fas fa-shopping-bag mr-2"></i>Belanja Lagi
            </a>
        </div>
    </div>
</div>
@endsection
