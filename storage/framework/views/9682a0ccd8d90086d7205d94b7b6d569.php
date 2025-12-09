

<?php $__env->startSection('title', 'Daftar Pesanan - Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                    <i class="fas fa-shopping-bag text-green-600 mr-2"></i>Daftar Pesanan
                </h1>
                <p class="text-gray-600 dark:text-gray-400">Kelola semua pesanan pelanggan</p>
            </div>
        </div>

        <!-- Search Filter -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
            <form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Search Order Number or Customer Name -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-search mr-2"></i>Cari Pesanan
                        </label>
                        <input type="text" name="search" value="<?php echo e(request('search')); ?>" 
                               placeholder="No. pesanan atau nama pelanggan..." 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                    </div>

                    <!-- Filter by Status -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-filter mr-2"></i>Status
                        </label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                            <option value="">Semua Status</option>
                            <option value="pending" <?php if(request('status') === 'pending'): ?> selected <?php endif; ?>>Pending</option>
                            <option value="paid" <?php if(request('status') === 'paid'): ?> selected <?php endif; ?>>Paid</option>
                            <option value="shipped" <?php if(request('status') === 'shipped'): ?> selected <?php endif; ?>>Shipped</option>
                            <option value="delivered" <?php if(request('status') === 'delivered'): ?> selected <?php endif; ?>>Delivered</option>
                            <option value="cancelled" <?php if(request('status') === 'cancelled'): ?> selected <?php endif; ?>>Cancelled</option>
                        </select>
                    </div>

                    <!-- Filter by Date -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-calendar mr-2"></i>Dari Tanggal
                        </label>
                        <input type="date" name="date_from" value="<?php echo e(request('date_from')); ?>" 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                    </div>

                    <!-- To Date -->
                    <div>
                        <label class="block text-sm font-bold text-gray-700 dark:text-gray-300 mb-2">
                            <i class="fas fa-calendar mr-2"></i>Sampai Tanggal
                        </label>
                        <input type="date" name="date_to" value="<?php echo e(request('date_to')); ?>" 
                               class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition flex items-center">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                    <?php if(request('search') || request('status') || request('date_from') || request('date_to')): ?>
                        <a href="<?php echo e(route('admin.orders.index')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-lg transition flex items-center">
                            <i class="fas fa-times mr-2"></i>Hapus Filter
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <?php if($orders->count() > 0): ?>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
            <table class="w-full">
                <thead class="bg-gray-50 dark:bg-gray-700 border-b-2 border-gray-200 dark:border-gray-600">
                    <tr>
                        <th class="px-6 py-4 text-left font-bold text-gray-700 dark:text-gray-300">No. Pesanan</th>
                        <th class="px-6 py-4 text-left font-bold text-gray-700 dark:text-gray-300">Pelanggan</th>
                        <th class="px-6 py-4 text-left font-bold text-gray-700 dark:text-gray-300">Total</th>
                        <th class="px-6 py-4 text-left font-bold text-gray-700 dark:text-gray-300">Status</th>
                        <th class="px-6 py-4 text-left font-bold text-gray-700 dark:text-gray-300">Tanggal</th>
                        <th class="px-6 py-4 text-center font-bold text-gray-700 dark:text-gray-300">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="px-6 py-4">
                                <span class="font-bold text-gray-900 dark:text-white"><?php echo e($order->order_number); ?></span>
                            </td>
                            <td class="px-6 py-4">
                                <div>
                                    <div class="font-bold text-gray-900 dark:text-white"><?php echo e($order->user->name); ?></div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400"><?php echo e($order->user->email); ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="font-bold text-green-600 dark:text-green-400">
                                    Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <?php
                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
                                        'paid' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
                                        'shipped' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
                                        'delivered' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
                                        'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300',
                                    ];
                                    $statusIcons = [
                                        'pending' => 'fa-clock',
                                        'paid' => 'fa-check-circle',
                                        'shipped' => 'fa-truck',
                                        'delivered' => 'fa-box-open',
                                        'cancelled' => 'fa-times-circle',
                                    ];
                                ?>
                                <span class="inline-block px-3 py-1 rounded-full text-sm font-bold <?php echo e($statusColors[$order->status] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'); ?>">
                                    <i class="fas <?php echo e($statusIcons[$order->status] ?? 'fa-info-circle'); ?> mr-1"></i>
                                    <?php echo e(ucfirst($order->status)); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                <?php echo e($order->created_at->format('d M Y H:i')); ?>

                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?php echo e(route('admin.orders.show', $order->id)); ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition">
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