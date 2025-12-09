

<?php $__env->startSection('title', 'Pembayaran - Cyrus'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <a href="<?php echo e(route('orders.index')); ?>" class="text-green-600 hover:text-green-700 font-bold">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Pesanan
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Order Info -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Detail Pesanan</h2>

            <div class="space-y-4 mb-6">
                <div>
                    <p class="text-gray-600 dark:text-gray-400 font-bold">Nomor Pesanan</p>
                    <p class="text-lg text-gray-900 dark:text-white"><?php echo e($order->order_number); ?></p>
                </div>

                <div>
                    <p class="text-gray-600 dark:text-gray-400 font-bold">Total Pembayaran</p>
                    <p class="text-3xl font-bold text-green-600">Rp<?php echo e(number_format($order->total_amount, 0, ',', '.')); ?></p>
                </div>

                <div>
                    <p class="text-gray-600 dark:text-gray-400 font-bold">Status Pembayaran</p>
                    <span class="inline-block px-3 py-1 rounded-full text-white font-bold
                        <?php if($payment->status === 'confirmed'): ?> bg-green-600
                        <?php elseif($payment->status === 'pending'): ?> bg-yellow-600
                        <?php else: ?> bg-red-600
                        <?php endif; ?>
                    ">
                        <?php if($payment->status === 'confirmed'): ?>
                            <i class="fas fa-check-circle mr-2"></i>Terkonfirmasi
                        <?php elseif($payment->status === 'pending'): ?>
                            <i class="fas fa-hourglass mr-2"></i>Menunggu Konfirmasi
                        <?php else: ?>
                            <i class="fas fa-times-circle mr-2"></i>Gagal
                        <?php endif; ?>
                    </span>
                </div>

                <?php if($payment->transfer_id): ?>
                    <div>
                        <p class="text-gray-600 dark:text-gray-400 font-bold">ID Transfer/Ref Pembayaran</p>
                        <p class="text-lg text-gray-900 dark:text-white font-mono"><?php echo e($payment->transfer_id); ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Item Pesanan</h3>
            <div class="space-y-3">
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex justify-between items-center py-2 border-b border-gray-200 dark:border-gray-700">
                        <div>
                            <p class="font-bold text-gray-900 dark:text-white"><?php echo e($item->product->name); ?></p>
                            <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($item->quantity); ?> x Rp<?php echo e(number_format($item->price, 0, ',', '.')); ?></p>
                        </div>
                        <span class="font-bold text-gray-900 dark:text-white">Rp<?php echo e(number_format($item->quantity * $item->price, 0, ',', '.')); ?></span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Payment Form -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
            <?php if($payment->status === 'confirmed'): ?>
                <div class="bg-green-50 border border-green-200 rounded-lg p-6 text-center">
                    <i class="fas fa-check-circle text-6xl text-green-600 mb-4"></i>
                    <h3 class="text-2xl font-bold text-green-600 mb-2">Pembayaran Berhasil!</h3>
                    <p class="text-gray-600 mb-4">Pesanan Anda telah dikonfirmasi. Silakan tunggu barang dikirimkan.</p>
                    <a href="<?php echo e(route('orders.index')); ?>" class="inline-block bg-green-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-green-700">
                        Lihat Pesanan Saya
                    </a>
                </div>
            <?php elseif($payment->status === 'pending' && $payment->transfer_id): ?>
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                    <i class="fas fa-hourglass-end text-6xl text-yellow-600 mb-4"></i>
                    <h3 class="text-2xl font-bold text-yellow-600 mb-2">Menunggu Konfirmasi</h3>
                    <p class="text-gray-600 mb-4">Admin sedang memverifikasi pembayaran Anda. Biasanya memakan waktu 1-2 jam kerja.</p>
                    <a href="<?php echo e(route('orders.show', $order->id)); ?>" class="inline-block bg-blue-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-700">
                        Detail Pesanan
                    </a>
                </div>
            <?php else: ?>
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Instruksi Pembayaran</h2>

                <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
                    <h3 class="font-bold text-blue-900 dark:text-blue-200 mb-2">Cara Pembayaran</h3>
                    <p class="text-blue-900 dark:text-blue-200 text-sm">Silakan transfer ke nomor rekening DANA pribadi kami melalui aplikasi DANA atau QR Code yang tersedia. Setelah melakukan transfer, masukkan ID/Referensi Pembayaran di bawah ini untuk verifikasi.</p>
                </div>

                <!-- QR Code Display -->
                

                <!-- QR Code Display -->
                <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-6 mb-6 text-center">
                    <p class="text-gray-600 dark:text-gray-300 font-bold mb-4">QR Code DANA (Scan dengan App DANA)</p>
                    <div class="w-64 h-64 bg-white dark:bg-gray-800 rounded-lg flex items-center justify-center mx-auto mb-4">
                        <!-- QR Code DANA - Tempat Anda Menempel Gambar QR -->
                        <img src="<?php echo e(asset('images/qr-dana.png')); ?>" alt="QR Code DANA" class="w-full h-full object-cover rounded-lg">
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 font-bold">Atau Transfer ke:</p>
                    <p class="text-2xl font-bold text-green-600 my-2">+62 XXX-XXXX-XXXX</p>
                    <p class="text-gray-600 dark:text-gray-400 text-sm">(Nomor DANA Pribadi)</p>
                </div>

                <!-- Payment Form -->
                <form action="<?php echo e(route('payment.store', $order->id)); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">
                            <i class="fas fa-info-circle text-blue-600 mr-2"></i>ID Transfer / Referensi Pembayaran
                        </label>
                        <input type="text" name="transfer_id" class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 <?php $__errorArgs = ['transfer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 dark:border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Contoh: TRF123456789" required>
                        <p class="text-gray-600 dark:text-gray-400 text-sm mt-2">Masukkan ID/Referensi dari aplikasi DANA setelah melakukan transfer</p>
                        <?php $__errorArgs = ['transfer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="text-red-500 text-sm"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition text-lg">
                        <i class="fas fa-check-circle mr-2"></i>Konfirmasi Pembayaran
                    </button>
                </form>

                <div class="mt-6 p-4 bg-gray-100 dark:bg-gray-700 rounded-lg">
                    <p class="text-gray-700 dark:text-gray-300 text-sm">
                        <strong>Catatan:</strong> Jangan tutup halaman ini sebelum melihat konfirmasi pembayaran. Pembayaran akan diverifikasi oleh admin dalam waktu 1-2 jam kerja.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/payment/show.blade.php ENDPATH**/ ?>