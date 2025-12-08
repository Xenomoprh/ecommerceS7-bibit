

<?php $__env->startSection('title', 'Keranjang - Cyrus'); ?>

<?php $__env->startSection('content'); ?>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-8">
        <i class="fas fa-shopping-cart mr-2"></i>Keranjang Belanja
    </h1>

    <?php if($cartItems->count() > 0): ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-green-600 text-white">
                                <tr>
                                    <th class="px-6 py-4 text-left">Produk</th>
                                    <th class="px-6 py-4 text-center">Harga</th>
                                    <th class="px-6 py-4 text-center">Jumlah</th>
                                    <th class="px-6 py-4 text-right">Subtotal</th>
                                    <th class="px-6 py-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-4">
                                                <div class="w-16 h-16 bg-gray-200 dark:bg-gray-700 rounded overflow-hidden">
                                                    <?php if($item->product->image): ?>
                                                        <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>" alt="<?php echo e($item->product->name); ?>" class="w-full h-full object-cover">
                                                    <?php else: ?>
                                                        <i class="fas fa-image text-2xl text-gray-400 dark:text-gray-500 flex items-center justify-center h-full"></i>
                                                    <?php endif; ?>
                                                </div>
                                                <div>
                                                    <p class="font-bold text-gray-900 dark:text-white"><?php echo e($item->product->name); ?></p>
                                                    <p class="text-sm text-gray-600 dark:text-gray-400"><?php echo e($item->product->category->name); ?></p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-center text-gray-900 dark:text-white">
                                            Rp<?php echo e(number_format($item->product->price, 0, ',', '.')); ?>

                                        </td>
                                        <td class="px-6 py-4">
                                            <form action="<?php echo e(route('cart.update', $item->id)); ?>" method="POST" class="flex items-center justify-center gap-2">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('PATCH'); ?>
                                                <input type="number" name="quantity" value="<?php echo e($item->quantity); ?>" min="1" max="<?php echo e($item->product->stock); ?>" class="w-16 px-2 py-1 border border-gray-300 dark:border-gray-600 rounded text-center bg-white dark:bg-gray-700 text-gray-900 dark:text-white" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        <td class="px-6 py-4 text-right font-bold text-lg text-gray-900 dark:text-white">
                                            Rp<?php echo e(number_format($item->product->price * $item->quantity, 0, ',', '.')); ?>

                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <form action="<?php echo e(route('cart.delete', $item->id)); ?>" method="POST" class="inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300 font-bold" onclick="return confirm('Hapus dari keranjang?')">
                                                    <i class="fas fa-trash mr-2"></i>Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="<?php echo e(route('home')); ?>" class="text-green-600 hover:text-green-700 font-bold">
                        <i class="fas fa-arrow-left mr-2"></i>Lanjut Belanja
                    </a>
                </div>
            </div>

            <!-- Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6 sticky top-24">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Ringkasan Pesanan</h2>

                    <div class="space-y-4 mb-6">
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Subtotal</span>
                            <span>Rp<?php echo e(number_format($total, 0, ',', '.')); ?></span>
                        </div>
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Ongkir</span>
                            <span>Gratis</span>
                        </div>
                        <div class="border-t dark:border-gray-700 pt-4 flex justify-between text-2xl font-bold text-gray-900 dark:text-white">
                            <span>Total</span>
                            <span class="text-green-600">Rp<?php echo e(number_format($total, 0, ',', '.')); ?></span>
                        </div>
                    </div>

                    <form action="<?php echo e(route('checkout')); ?>" method="POST" class="space-y-4">
                        <?php echo csrf_field(); ?>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Alamat Pengiriman</label>
                            <textarea name="address" rows="3" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600" required><?php echo e(auth()->user()->address); ?></textarea>
                        </div>

                        <div>
                            <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nomor Telepon</label>
                            <input type="tel" name="phone" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600" value="<?php echo e(auth()->user()->phone); ?>" required>
                        </div>

                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg transition text-lg">
                            <i class="fas fa-credit-card mr-2"></i>Lanjut ke Pembayaran
                        </button>
                    </form>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
            <p class="text-2xl font-bold text-gray-600 dark:text-gray-300">Keranjang Anda kosong</p>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Tambahkan produk untuk mulai berbelanja</p>
            <a href="<?php echo e(route('home')); ?>" class="inline-block mt-6 bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition">
                <i class="fas fa-shopping-bag mr-2"></i>Belanja Sekarang
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/cart/index.blade.php ENDPATH**/ ?>