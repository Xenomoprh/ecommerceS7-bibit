

<?php $__env->startSection('title', 'Detail Pesanan - Admin'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="mb-8">
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="text-green-600 hover:text-green-700 font-bold mb-4 inline-block">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar Pesanan
        </a>
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">Pesanan <?php echo e($order->order_number); ?></h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="md:col-span-2">
            <!-- Order Status Section -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Status Pesanan</h2>
                
                <?php
                    $statusColors = [
                        'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
                        'paid' => 'bg-blue-100 text-blue-800 border-blue-300',
                        'shipped' => 'bg-purple-100 text-purple-800 border-purple-300',
                        'delivered' => 'bg-green-100 text-green-800 border-green-300',
                        'cancelled' => 'bg-red-100 text-red-800 border-red-300',
                    ];
                    $statusIcons = [
                        'pending' => 'fa-clock',
                        'paid' => 'fa-check-circle',
                        'shipped' => 'fa-truck',
                        'delivered' => 'fa-box-open',
                        'cancelled' => 'fa-times-circle',
                    ];
                ?>

                <div class="mb-6">
                    <div class="inline-block px-6 py-3 rounded-lg text-lg font-bold border-2 <?php echo e($statusColors[$order->status] ?? 'bg-gray-100 text-gray-800 border-gray-300'); ?>">
                        <i class="fas <?php echo e($statusIcons[$order->status] ?? 'fa-info-circle'); ?> mr-2"></i>
                        <?php echo e(ucfirst($order->status)); ?>

                    </div>
                </div>

                <!-- Update Status Form -->
                <form action="<?php echo e(route('admin.orders.updateStatus', $order->id)); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    
                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Ubah Status ke:</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="pending" <?php if($order->status === 'pending'): ?> selected disabled <?php endif; ?>>Pending (Menunggu Pembayaran)</option>
                            <option value="paid" <?php if($order->status === 'paid'): ?> selected disabled <?php endif; ?>>Paid (Sudah Dibayar)</option>
                            <option value="shipped" <?php if($order->status === 'shipped'): ?> selected disabled <?php endif; ?>>Shipped (Sedang Dikirim)</option>
                            <option value="delivered" <?php if($order->status === 'delivered'): ?> selected disabled <?php endif; ?>>Delivered (Terkirim)</option>
                            <option value="cancelled" <?php if($order->status === 'cancelled'): ?> selected disabled <?php endif; ?>>Cancelled (Dibatalkan)</option>
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan Status
                    </button>
                </form>
            </div>

            <!-- Order Items -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Item Pesanan</h2>
                
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700 border-b-2 border-gray-200 dark:border-gray-600">
                            <tr>
                                <th class="px-4 py-3 text-left font-bold text-gray-700 dark:text-gray-300">Produk</th>
                                <th class="px-4 py-3 text-center font-bold text-gray-700 dark:text-gray-300">Jumlah</th>
                                <th class="px-4 py-3 text-right font-bold text-gray-700 dark:text-gray-300">Harga Satuan</th>
                                <th class="px-4 py-3 text-right font-bold text-gray-700 dark:text-gray-300">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="border-b border-gray-200 dark:border-gray-700">
                                    <td class="px-4 py-3">
                                        <a href="<?php echo e(route('products.show', $item->product->slug)); ?>" class="text-green-600 hover:text-green-700 font-bold">
                                            <?php echo e($item->product->name); ?>

                                        </a>
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-900 dark:text-gray-100"><?php echo e($item->quantity); ?></td>
                                    <td class="px-4 py-3 text-right text-gray-900 dark:text-gray-100">Rp<?php echo e(number_format($item->price, 0, ',', '.')); ?></td>
                                    <td class="px-4 py-3 text-right font-bold text-gray-900 dark:text-white">
                                        Rp<?php echo e(number_format($item->price * $item->quantity, 0, ',', '.')); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-6 pt-6 border-t-2 border-gray-200 dark:border-gray-700">
                    <div class="flex justify-end">
                        <div class="w-full md:w-1/3">
                            <div class="flex justify-between mb-2">
                                <span class="font-bold text-gray-700 dark:text-gray-300">Subtotal:</span>
                                <span class="text-gray-700 dark:text-gray-300">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></span>
                            </div>
                            <div class="flex justify-between text-2xl font-bold text-green-600 pt-2 border-t-2 border-gray-200 dark:border-gray-700">
                                <span>Total:</span>
                                <span>Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Informasi Pengiriman</h2>
                
                <?php if($order->shipping_courier): ?>
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">Ekspedisi:</label>
                            <p class="text-gray-700 dark:text-gray-300 text-lg font-bold"><?php echo e($order->shipping_courier); ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">Nomor Tracking:</label>
                            <p class="text-gray-700 dark:text-gray-300 font-mono bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg p-3"><?php echo e($order->shipping_tracking_number); ?></p>
                        </div>

                        <?php if($order->shipped_at): ?>
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">Tanggal Dikirim:</label>
                                <p class="text-gray-700 dark:text-gray-300"><?php echo e($order->shipped_at->format('d M Y H:i')); ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">Belum ada informasi pengiriman</p>
                <?php endif; ?>

                <!-- Add/Update Shipping Form -->
                <form action="<?php echo e(route('admin.orders.updateShipping', $order->id)); ?>" method="POST" class="space-y-4 pt-6 border-t-2 border-gray-200 dark:border-gray-700">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>
                    
                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Pilih Ekspedisi:</label>
                        <select name="shipping_courier" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600" required>
                            <option value="">-- Pilih Ekspedisi --</option>
                            <option value="JNT" <?php if($order->shipping_courier === 'JNT'): ?> selected <?php endif; ?>>JNT Express</option>
                            <option value="JNE" <?php if($order->shipping_courier === 'JNE'): ?> selected <?php endif; ?>>JNE</option>
                            <option value="Pos Indonesia" <?php if($order->shipping_courier === 'Pos Indonesia'): ?> selected <?php endif; ?>>Pos Indonesia</option>
                            <option value="SiCepat" <?php if($order->shipping_courier === 'SiCepat'): ?> selected <?php endif; ?>>SiCepat</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">
                            <i class="fas fa-barcode mr-2"></i>Nomor Tracking / Resi
                        </label>
                        <input type="text" name="shipping_tracking_number" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600" placeholder="Contoh: JNT123456789" value="<?php echo e($order->shipping_tracking_number); ?>" required>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mt-2">Masukkan nomor resi/tracking dari ekspedisi</p>
                    </div>

                    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-truck mr-2"></i>Simpan Informasi Pengiriman
                    </button>
                </form>
            </div>

            <!-- Payment Info -->
            <?php if($order->payment): ?>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Informasi Pembayaran</h2>
                    
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">Metode Pembayaran:</label>
                            <p class="text-gray-700 dark:text-gray-300"><?php echo e(ucfirst(str_replace('_', ' ', $order->payment->method))); ?></p>
                        </div>
                        
                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">Jumlah:</label>
                            <p class="text-gray-700 dark:text-gray-300">Rp<?php echo e(number_format($order->payment->amount, 0, ',', '.')); ?></p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">Status Pembayaran:</label>
                            <?php
                                $paymentStatusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'confirmed' => 'bg-green-100 text-green-800',
                                    'failed' => 'bg-red-100 text-red-800',
                                ];
                            ?>
                            <span class="inline-block px-3 py-1 rounded-full text-sm font-bold <?php echo e($paymentStatusColors[$order->payment->status] ?? 'bg-gray-100 text-gray-800'); ?>">
                                <?php echo e(ucfirst($order->payment->status)); ?>

                            </span>
                        </div>

                        <?php if($order->payment->transfer_id): ?>
                            <div>
                                <label class="block text-gray-700 dark:text-gray-300 font-bold mb-1">ID Transfer dari Pelanggan:</label>
                                <div class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg p-3 font-mono text-green-700 dark:text-green-400 font-bold">
                                    <?php echo e($order->payment->transfer_id); ?>

                                </div>
                                <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">
                                    <i class="fas fa-info-circle mr-1"></i>Verifikasi ID Transfer ini dengan bukti pembayaran
                                </p>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Update Payment Status Form -->
                    <form action="<?php echo e(route('admin.payments.updateStatus', $order->payment->id)); ?>" method="POST" class="space-y-4 pt-6 border-t-2 border-gray-200 dark:border-gray-700">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PATCH'); ?>
                        
                        <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-4">
                            <p class="text-blue-800 dark:text-blue-200 text-sm">
                                <i class="fas fa-check-circle mr-2"></i>
                                <strong>Catatan Admin:</strong> Periksa ID Transfer pelanggan sesuai dengan bukti pembayaran sebelum mengubah status.
                            </p>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Ubah Status Pembayaran ke:</label>
                            <select name="status" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="pending" <?php if($order->payment->status === 'pending'): ?> selected disabled <?php endif; ?>>
                                    ⏳ Pending (Menunggu Verifikasi)
                                </option>
                                <option value="confirmed" <?php if($order->payment->status === 'confirmed'): ?> selected disabled <?php endif; ?>>
                                    ✓ Confirmed (Pembayaran Terverifikasi)
                                </option>
                                <option value="failed" <?php if($order->payment->status === 'failed'): ?> selected disabled <?php endif; ?>>
                                    ✕ Failed (Pembayaran Gagal/Ditolak)
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Catatan (Opsional)</label>
                            <textarea name="notes" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600" placeholder="Catatan untuk keperluan internal admin (misal: verifikasi tidak cocok, dll)..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition">
                            <i class="fas fa-check-double mr-2"></i>Verifikasi & Simpan Status Pembayaran
                        </button>
                    </form>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="md:col-span-1">
            <!-- Customer Info -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 mb-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Informasi Pelanggan</h3>
                
                <div class="space-y-3">
                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold text-sm mb-1">Nama:</label>
                        <p class="text-gray-700 dark:text-gray-300"><?php echo e($order->user->name ?? 'Pelanggan Terhapus/Guest'); ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold text-sm mb-1">Email:</label>
                        <p class="text-gray-700 dark:text-gray-300 break-all"><?php echo e($order->user->email ?? '-'); ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold text-sm mb-1">Telepon:</label>
                        <p class="text-gray-700 dark:text-gray-300"><?php echo e($order->phone); ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold text-sm mb-1">Alamat Pengiriman:</label>
                        <p class="text-gray-700 dark:text-gray-300"><?php echo e($order->address); ?></p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Ringkasan Pesanan</h3>
                
                <div class="space-y-3">
                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold text-sm mb-1">No. Pesanan:</label>
                        <p class="text-gray-700 dark:text-gray-300 font-mono"><?php echo e($order->order_number); ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold text-sm mb-1">Tanggal Pesan:</label>
                        <p class="text-gray-700 dark:text-gray-300"><?php echo e($order->created_at->format('d M Y H:i')); ?></p>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold text-sm mb-1">Total Item:</label>
                        <p class="text-gray-700 dark:text-gray-300"><?php echo e($order->items->count()); ?> produk</p>
                    </div>

                    <div class="pt-4 border-t-2 border-gray-200 dark:border-gray-700">
                        <label class="block text-gray-700 dark:text-gray-300 font-bold text-sm mb-1">Total Pesanan:</label>
                        <p class="text-2xl font-bold text-green-600">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/admin/orders/show.blade.php ENDPATH**/ ?>