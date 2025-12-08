@extends('layouts.app')

@section('title', 'Pesanan Saya - Cyrus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-8">
        <i class="fas fa-box mr-2"></i>Pesanan Saya
    </h1>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="p-6 border-b flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900">{{ $order->order_number }}</h3>
                            <p class="text-gray-600 text-sm">{{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <span class="inline-block px-4 py-2 rounded-full text-white font-bold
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

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <p class="text-gray-600 font-bold mb-2">Total Pesanan</p>
                                <p class="text-3xl font-bold text-green-600">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-600 font-bold mb-2">Status Pembayaran</p>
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
                        </div>

                        <h4 class="font-bold text-gray-900 mb-4">Item Pesanan</h4>
                        <div class="space-y-2 mb-6">
                            @foreach($order->items as $item)
                                <div class="flex justify-between text-gray-700">
                                    <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                                    <span>Rp{{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>

                        <div class="flex gap-4">
                            <a href="{{ route('orders.show', $order->id) }}" class="flex-1 bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 text-center transition">
                                <i class="fas fa-eye mr-2"></i>Lihat Detail
                            </a>
                            @if($order->status === 'pending' && $order->payment->status !== 'confirmed')
                                <a href="{{ route('payment.show', $order->id) }}" class="flex-1 bg-green-600 text-white font-bold py-2 rounded-lg hover:bg-green-700 text-center transition">
                                    <i class="fas fa-credit-card mr-2"></i>Bayar Sekarang
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $orders->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-lg p-12 text-center">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-2xl font-bold text-gray-600">Anda belum memiliki pesanan</p>
            <p class="text-gray-500 mt-2">Mulai berbelanja sekarang untuk membuat pesanan pertama Anda</p>
            <a href="{{ route('home') }}" class="inline-block mt-6 bg-green-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-700">
                <i class="fas fa-shopping-bag mr-2"></i>Belanja Sekarang
            </a>
        </div>
    @endif
</div>
@endsection
