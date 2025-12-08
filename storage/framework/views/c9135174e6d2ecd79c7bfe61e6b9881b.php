

<?php $__env->startSection('title', 'Pesanan Saya - Cyrus'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 mb-8">
        <i class="fas fa-box mr-2"></i>Pesanan Saya
    </h1>

    <?php if($orders->count() > 0): ?>
        <div class="space-y-6">
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="p-6 border-b flex justify-between items-center">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900"><?php echo e($order->order_number); ?></h3>
                            <p class="text-gray-600 text-sm"><?php echo e($order->created_at->format('d M Y H:i')); ?></p>
                        </div>
                        <span class="inline-block px-4 py-2 rounded-full text-white font-bold
                            <?php if($order->status === 'delivered'): ?> bg-green-600
                            <?php elseif($order->status === 'shipped'): ?> bg-blue-600
                            <?php elseif($order->status === 'paid'): ?> bg-purple-600
                            <?php else: ?> bg-yellow-600
                            <?php endif; ?>
                        ">
                            <?php if($order->status === 'delivered'): ?>
                                <i class="fas fa-check-circle mr-2"></i>Terkirim
                            <?php elseif($order->status === 'shipped'): ?>
                                <i class="fas fa-truck mr-2"></i>Sedang Dikirim
                            <?php elseif($order->status === 'paid'): ?>
                                <i class="fas fa-check mr-2"></i>Terbayar
                            <?php else: ?>
                                <i class="fas fa-hourglass mr-2"></i>Menunggu Pembayaran
                            <?php endif; ?>
                        </span>
                    </div>

                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div>
                                <p class="text-gray-600 font-bold mb-2">Total Pesanan</p>
                                <p class="text-3xl font-bold text-green-600">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
                            </div>
                            <div>
                                <p class="text-gray-600 font-bold mb-2">Status Pembayaran</p>
                                <span class="inline-block px-3 py-1 rounded-full text-white font-bold
                                    <?php if($order->payment->status === 'confirmed'): ?> bg-green-600
                                    <?php elseif($order->payment->status === 'pending'): ?> bg-yellow-600
                                    <?php else: ?> bg-red-600
                                    <?php endif; ?>
                                ">
                                    <?php if($order->payment->status === 'confirmed'): ?>
                                        <i class="fas fa-check-circle mr-2"></i>Terkonfirmasi
                                    <?php elseif($order->payment->status === 'pending'): ?>
                                        <i class="fas fa-hourglass mr-2"></i>Menunggu Konfirmasi
                                    <?php else: ?>
                                        <i class="fas fa-times-circle mr-2"></i>Gagal
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>

                        <h4 class="font-bold text-gray-900 mb-4">Item Pesanan</h4>
                        <div class="space-y-2 mb-6">
                            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex justify-between text-gray-700">
                                    <span><?php echo e($item->product->name); ?> x <?php echo e($item->quantity); ?></span>
                                    <span>Rp<?php echo e(number_format($item->quantity * $item->price, 0, ',', '.')); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        <div class="flex gap-4">
                            <a href="<?php echo e(route('orders.show', $order->id)); ?>" class="flex-1 bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 text-center transition">
                                <i class="fas fa-eye mr-2"></i>Lihat Detail
                            </a>
                            <?php if($order->status === 'pending' && $order->payment->status !== 'confirmed'): ?>
                                <a href="<?php echo e(route('payment.show', $order->id)); ?>" class="flex-1 bg-green-600 text-white font-bold py-2 rounded-lg hover:bg-green-700 text-center transition">
                                    <i class="fas fa-credit-card mr-2"></i>Bayar Sekarang
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            <?php echo e($orders->links()); ?>

        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-lg p-12 text-center">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-2xl font-bold text-gray-600">Anda belum memiliki pesanan</p>
            <p class="text-gray-500 mt-2">Mulai berbelanja sekarang untuk membuat pesanan pertama Anda</p>
            <a href="<?php echo e(route('home')); ?>" class="inline-block mt-6 bg-green-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-700">
                <i class="fas fa-shopping-bag mr-2"></i>Belanja Sekarang
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/orders/index.blade.php ENDPATH**/ ?>