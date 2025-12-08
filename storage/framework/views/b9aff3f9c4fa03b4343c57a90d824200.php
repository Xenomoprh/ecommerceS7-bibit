

<?php $__env->startSection('page-title', 'Dashboard'); ?>

<?php $__env->startSection('title', 'Dashboard - Admin Cyrus'); ?>

<?php $__env->startSection('content'); ?>
<!-- Key Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Revenue -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 dark:from-green-700 dark:to-green-800 rounded-lg shadow-lg p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-green-100 text-sm font-bold">Total Pendapatan</p>
                <p class="text-3xl font-bold mt-2">Rp<?php echo e(number_format($totalRevenue, 0, ',', '.')); ?></p>
                <p class="text-green-100 text-xs mt-1">Pesanan selesai</p>
            </div>
            <i class="fas fa-dollar-sign text-5xl opacity-20"></i>
        </div>
    </div>

    <!-- Orders Pending -->
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 dark:from-yellow-700 dark:to-yellow-800 rounded-lg shadow-lg p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-yellow-100 text-sm font-bold">Pesanan Pending</p>
                <p class="text-3xl font-bold mt-2"><?php echo e($pendingOrders); ?></p>
                <p class="text-yellow-100 text-xs mt-1">Menunggu pembayaran</p>
            </div>
            <i class="fas fa-hourglass-half text-5xl opacity-20"></i>
        </div>
    </div>

    <!-- Orders to Ship -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 dark:from-blue-700 dark:to-blue-800 rounded-lg shadow-lg p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-blue-100 text-sm font-bold">Siap Dikirim</p>
                <p class="text-3xl font-bold mt-2"><?php echo e($toShipOrders); ?></p>
                <p class="text-blue-100 text-xs mt-1">Status: Terbayar</p>
            </div>
            <i class="fas fa-boxes text-5xl opacity-20"></i>
        </div>
    </div>

    <!-- Total Products -->
    <div class="bg-gradient-to-br from-purple-500 to-purple-600 dark:from-purple-700 dark:to-purple-800 rounded-lg shadow-lg p-6 text-white">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-purple-100 text-sm font-bold">Total Produk</p>
                <p class="text-3xl font-bold mt-2"><?php echo e($totalProducts); ?></p>
                <p class="text-purple-100 text-xs mt-1">Aktif di katalog</p>
            </div>
            <i class="fas fa-box text-5xl opacity-20"></i>
        </div>
    </div>
</div>

<!-- Secondary Statistics -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Low Stock Products -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Stok Rendah</h3>
            <i class="fas fa-exclamation-triangle text-2xl text-red-500 opacity-50"></i>
        </div>
        <p class="text-3xl font-bold text-red-600 mb-2"><?php echo e($lowStockProducts); ?></p>
        <p class="text-sm text-gray-600 dark:text-gray-400">Produk dengan stok kurang dari 5</p>
        <a href="<?php echo e(route('admin.products.index')); ?>" class="text-blue-600 hover:text-blue-700 text-sm font-bold mt-3 inline-block">
            <i class="fas fa-arrow-right mr-1"></i>Lihat detail
        </a>
    </div>

    <!-- Total Users -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Total Pengguna</h3>
            <i class="fas fa-users text-2xl text-blue-500 opacity-50"></i>
        </div>
        <p class="text-3xl font-bold text-blue-600 mb-2"><?php echo e($totalUsers); ?></p>
        <p class="text-sm text-gray-600 dark:text-gray-400">Pengguna terdaftar di sistem</p>
    </div>

    <!-- Conversion Rate -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white">Tingkat Konversi</h3>
            <i class="fas fa-chart-pie text-2xl text-green-500 opacity-50"></i>
        </div>
        <p class="text-3xl font-bold text-green-600 mb-2"><?php echo e(round(($totalOrders / max($totalUsers, 1)) * 100, 1)); ?>%</p>
        <p class="text-sm text-gray-600 dark:text-gray-400">Pembelian per pengguna</p>
    </div>
</div>

<!-- Recent Orders & Activities -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <!-- Recent Orders -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
            <i class="fas fa-shopping-bag mr-2 text-green-600"></i>Pesanan Terbaru
        </h2>
        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 dark:text-white"><?php echo e($order->order_number); ?></p>
                        <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($order->user->name); ?></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
                        <span class="inline-block px-3 py-1 rounded-full text-white text-xs font-bold mt-1
                            <?php if($order->status === 'delivered'): ?> bg-green-600
                            <?php elseif($order->status === 'shipped'): ?> bg-blue-600
                            <?php elseif($order->status === 'paid'): ?> bg-purple-600
                            <?php else: ?> bg-yellow-600
                            <?php endif; ?>
                        ">
                            <?php if($order->status === 'delivered'): ?>
                                Terkirim
                            <?php elseif($order->status === 'shipped'): ?>
                                Dikirim
                            <?php elseif($order->status === 'paid'): ?>
                                Terbayar
                            <?php else: ?>
                                Pending
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-600 dark:text-gray-400 text-center py-4">Tidak ada pesanan</p>
            <?php endif; ?>
        </div>
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="text-blue-600 hover:text-blue-700 text-sm font-bold mt-4 inline-block">
            <i class="fas fa-arrow-right mr-1"></i>Lihat semua pesanan
        </a>
    </div>

    <!-- Top Products -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4 flex items-center">
            <i class="fas fa-fire mr-2 text-orange-600"></i>Produk Terpopuler
        </h2>
        <div class="space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $topProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-600 transition">
                    <div class="flex-1">
                        <p class="font-bold text-gray-900 dark:text-white"><?php echo e($product->name); ?></p>
                        <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($product->category->name); ?></p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-orange-600"><?php echo e($product->total_sold ?? 0); ?> terjual</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></p>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <p class="text-gray-600 dark:text-gray-400 text-center py-4">Tidak ada produk</p>
            <?php endif; ?>
        </div>
        <a href="<?php echo e(route('admin.products.index')); ?>" class="text-blue-600 hover:text-blue-700 text-sm font-bold mt-4 inline-block">
            <i class="fas fa-arrow-right mr-1"></i>Lihat semua produk
        </a>
    </div>
</div>

<!-- Order Status Distribution -->
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-8">
    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6 flex items-center">
        <i class="fas fa-chart-bar mr-2 text-blue-600"></i>Distribusi Status Pesanan
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Pending -->
        <div class="text-center p-4 bg-yellow-50 dark:bg-yellow-900 rounded-lg">
            <p class="text-3xl font-bold text-yellow-600"><?php echo e($statusCounts['pending'] ?? 0); ?></p>
            <p class="text-gray-600 dark:text-yellow-200 text-sm mt-2">
                <i class="fas fa-hourglass-half mr-1"></i>Pending
            </p>
        </div>

        <!-- Paid -->
        <div class="text-center p-4 bg-purple-50 dark:bg-purple-900 rounded-lg">
            <p class="text-3xl font-bold text-purple-600"><?php echo e($statusCounts['paid'] ?? 0); ?></p>
            <p class="text-gray-600 dark:text-purple-200 text-sm mt-2">
                <i class="fas fa-check-circle mr-1"></i>Terbayar
            </p>
        </div>

        <!-- Shipped -->
        <div class="text-center p-4 bg-blue-50 dark:bg-blue-900 rounded-lg">
            <p class="text-3xl font-bold text-blue-600"><?php echo e($statusCounts['shipped'] ?? 0); ?></p>
            <p class="text-gray-600 dark:text-blue-200 text-sm mt-2">
                <i class="fas fa-truck mr-1"></i>Dikirim
            </p>
        </div>

        <!-- Delivered -->
        <div class="text-center p-4 bg-green-50 dark:bg-green-900 rounded-lg">
            <p class="text-3xl font-bold text-green-600"><?php echo e($statusCounts['delivered'] ?? 0); ?></p>
            <p class="text-gray-600 dark:text-green-200 text-sm mt-2">
                <i class="fas fa-home mr-1"></i>Terkirim
            </p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Aksi Cepat</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="<?php echo e(route('admin.products.create')); ?>" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
            <i class="fas fa-plus mr-2"></i>Tambah Produk
        </a>
        <a href="<?php echo e(route('admin.categories.create')); ?>" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
            <i class="fas fa-folder-plus mr-2"></i>Tambah Kategori
        </a>
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
            <i class="fas fa-list mr-2"></i>Lihat Pesanan
        </a>
        <a href="<?php echo e(route('settings.index')); ?>" class="bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-4 rounded-lg text-center transition">
            <i class="fas fa-cog mr-2"></i>Pengaturan
        </a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>