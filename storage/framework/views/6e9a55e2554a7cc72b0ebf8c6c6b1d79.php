

<?php $__env->startSection('title', 'Konfirmasi Pembayaran - Cyrus'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <?php if($payment->status === 'confirmed'): ?>
                <i class="fas fa-check-circle text-6xl text-green-600 mb-4"></i>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Pembayaran Berhasil Diverifikasi!</h1>
                <p class="text-xl text-green-600 font-bold">Status: ✓ Confirmed</p>
            <?php elseif($payment->status === 'failed'): ?>
                <i class="fas fa-times-circle text-6xl text-red-600 mb-4"></i>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Pembayaran Ditolak</h1>
                <p class="text-xl text-red-600 font-bold">Status: ✕ Failed</p>
            <?php else: ?>
                <i class="fas fa-hourglass-end text-6xl text-yellow-600 mb-4"></i>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">Pembayaran Diterima!</h1>
                <p class="text-xl text-yellow-600 font-bold">Status: ⏳ Menunggu Verifikasi</p>
            <?php endif; ?>
        </div>

        <!-- Status Badge -->
        <div class="text-center mb-8">
            <?php
                $statusColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'confirmed' => 'bg-green-100 text-green-800',
                    'failed' => 'bg-red-100 text-red-800',
                ];
            ?>
            <span class="inline-block px-6 py-2 rounded-full text-lg font-bold <?php echo e($statusColors[$payment->status] ?? 'bg-gray-100 text-gray-800'); ?>">
                <?php echo e(ucfirst($payment->status)); ?>

            </span>
        </div>

        <!-- Transfer ID -->
        <div class="mb-8">
            <p class="text-xl text-gray-600 dark:text-gray-400 mb-2">ID Transfer/Referensi:</p>
            <p class="font-mono font-bold text-green-700 dark:text-green-400 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg p-4">
                <?php echo e($payment->transfer_id); ?>

            </p>
        </div>

        <!-- Status Info Box -->
        <?php if($payment->status === 'confirmed'): ?>
            <div class="bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg p-6 mb-8">
                <h2 class="text-lg font-bold text-green-900 dark:text-green-200 mb-2">✓ Pembayaran Terverifikasi</h2>
                <p class="text-green-900 dark:text-green-200">
                    Pembayaran Anda telah berhasil diverifikasi oleh admin. Pesanan Anda akan segera diproses dan dikirimkan.
                </p>
            </div>
        <?php elseif($payment->status === 'failed'): ?>
            <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-6 mb-8">
                <h2 class="text-lg font-bold text-red-900 dark:text-red-200 mb-2">✕ Pembayaran Ditolak</h2>
                <p class="text-red-900 dark:text-red-200 mb-3">
                    Pembayaran Anda telah ditolak oleh admin. Kemungkinan penyebab:
                </p>
                <ul class="text-red-900 dark:text-red-200 list-disc list-inside mb-3">
                    <li>ID Transfer tidak sesuai dengan jumlah pembayaran</li>
                    <li>Bukti pembayaran tidak valid</li>
                    <li>Transfer dari pihak lain</li>
                </ul>
                <?php if($payment->notes): ?>
                    <p class="text-red-900 dark:text-red-200"><strong>Catatan Admin:</strong> <?php echo e($payment->notes); ?></p>
                <?php endif; ?>
                <p class="text-red-900 dark:text-red-200 mt-3">
                    Silakan hubungi customer service untuk informasi lebih lanjut atau coba melakukan pembayaran ulang.
                </p>
            </div>
        <?php else: ?>
            <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-6 mb-8">
                <h2 class="text-lg font-bold text-blue-900 dark:text-blue-200 mb-4">⏳ Menunggu Verifikasi</h2>
                <p class="text-blue-900 dark:text-blue-200 mb-4">
                    Data transfer Anda telah kami terima. Admin sedang memverifikasi pembayaran Anda melalui aplikasi DANA.
                </p>
                <p class="text-blue-900 dark:text-blue-200 font-bold">
                    Biasanya proses verifikasi memakan waktu 1-2 jam kerja.
                </p>
            </div>
        <?php endif; ?>

        <!-- Payment Details -->
        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 mb-8">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white mb-4">Detail Pembayaran</h2>
            <div class="space-y-3">
                <div class="flex justify-between">
                    <span class="text-gray-700 dark:text-gray-300">Nomor Pesanan:</span>
                    <span class="font-bold text-gray-900 dark:text-white"><?php echo e($payment->order->order_number); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 dark:text-gray-300">Total Pembayaran:</span>
                    <span class="font-bold text-green-600 text-lg">Rp<?php echo e(number_format($payment->order->total_amount, 0, ',', '.')); ?></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 dark:text-gray-300">Metode Pembayaran:</span>
                    <span class="font-bold text-gray-900 dark:text-white">DANA Transfer</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-700 dark:text-gray-300">Tanggal Bayar:</span>
                    <span class="font-bold text-gray-900 dark:text-white"><?php echo e($payment->created_at->format('d M Y H:i')); ?></span>
                </div>
                <?php if($payment->notes && $payment->status !== 'failed'): ?>
                    <div class="flex justify-between pt-3 border-t border-gray-200 dark:border-gray-600">
                        <span class="text-gray-700 dark:text-gray-300">Catatan Admin:</span>
                        <span class="font-bold text-blue-600 dark:text-blue-400"><?php echo e($payment->notes); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-4 justify-center">
            <a href="<?php echo e(route('orders.show', $payment->order->id)); ?>" class="bg-blue-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-blue-700 transition">
                <i class="fas fa-eye mr-2"></i>Lihat Detail Pesanan
            </a>
            <a href="<?php echo e(route('home')); ?>" class="bg-gray-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-home mr-2"></i>Kembali ke Beranda
            </a>
        </div>

        <!-- Important Notice -->
        <?php if($payment->status === 'pending'): ?>
            <div class="mt-8 p-4 bg-yellow-50 dark:bg-yellow-900 border border-yellow-200 dark:border-yellow-700 rounded-lg">
                <p class="text-yellow-900 dark:text-yellow-200 text-sm">
                    <strong>Catatan Penting:</strong> Jangan tutup atau refresh halaman ini sampai Anda melihat konfirmasi dari admin. Anda akan menerima notifikasi saat pembayaran diverifikasi.
                </p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/payment/confirm.blade.php ENDPATH**/ ?>