

<?php $__env->startSection('title', 'Daftar Pesanan - Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 mb-2">
                <i class="fas fa-shopping-bag text-green-600 mr-2"></i>Daftar Pesanan
            </h1>
            <p class="text-gray-600">Kelola semua pesanan pelanggan</p>
        </div>
    </div>

    <?php if($orders->count() > 0): ?>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 border-b-2 border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left font-bold text-gray-700">No. Pesanan</th>
                        <th class="px-6 py-4 text-left font-bold text-gray-700">Pelanggan</th>
                        <th class="px-6 py-4 text-left font-bold text-gray-700">Total</th>
                        <th class="px-6 py-4 text-left font-bold text-gray-700">Status</th>
                        <th class="px-6 py-4 text-left font-bold text-gray-700">Tanggal</th>
                        <th class="px-6 py-4 text-center font-bold text-gray-700">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-gray-200 hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-900"><?php echo e($order->order_number); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <div class="font-bold text-gray-900"><?php echo e($order->user->name); ?></div>
                                    <div class="text-sm text-gray-500"><?php echo e($order->user->email); ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-green-600">
                                    Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800',
                                        'paid' => 'bg-blue-100 text-blue-800',
                                        'shipped' => 'bg-purple-100 text-purple-800',
                                        'delivered' => 'bg-green-100 text-green-800',
                                        'cancelled' => 'bg-red-100 text-red-800',
                                    ];
                                    $statusIcons = [
                                        'pending' => 'fa-clock',
                                        'paid' => 'fa-check-circle',
                                        'shipped' => 'fa-truck',
                                        'delivered' => 'fa-box-open',
                                        'cancelled' => 'fa-times-circle',
                                    ];
                                ?>
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-bold <?php echo e($statusColors[$order->status] ?? 'bg-gray-100 text-gray-800'); ?>">
                                    <i class="fas <?php echo e($statusIcons[$order->status] ?? 'fa-info-circle'); ?> mr-1"></i>
                                    <?php echo e(ucfirst($order->status)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                <?php echo e($order->created_at->format('d M Y H:i')); ?>

                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>" class="inline-block bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            <?php echo e($orders->links()); ?>

        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-lg p-12 text-center">
            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
            <p class="text-2xl font-bold text-gray-600">Belum ada pesanan</p>
            <p class="text-gray-500 mt-2">Semua pesanan pelanggan akan ditampilkan di sini</p>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>