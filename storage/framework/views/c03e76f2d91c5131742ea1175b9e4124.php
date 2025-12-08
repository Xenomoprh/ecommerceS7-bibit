

<?php $__env->startSection('page-title', 'Produk'); ?>

<?php $__env->startSection('title', 'Produk - Admin Cyrus'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-8">
    <a href="<?php echo e(route('admin.products.create')); ?>" class="bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 inline-block">
        <i class="fas fa-plus mr-2"></i>Tambah Produk Baru
    </a>
</div>

<?php if($products->count() > 0): ?>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left">Gambar</th>
                        <th class="px-6 py-3 text-left">Nama Produk</th>
                        <th class="px-6 py-3 text-left">Kategori</th>
                        <th class="px-6 py-3 text-right">Harga</th>
                        <th class="px-6 py-3 text-center">Stok</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="w-12 h-12 bg-gray-200 rounded overflow-hidden">
                                    <?php if($product->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <i class="fas fa-image text-gray-400 flex items-center justify-center h-full"></i>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900"><?php echo e($product->name); ?></td>
                            <td class="px-6 py-4 text-gray-700"><?php echo e($product->category->name); ?></td>
                            <td class="px-6 py-4 text-right font-bold text-green-600">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></td>
                            <td class="px-6 py-4 text-center">
                                <span class="<?php if($product->stock > 0): ?> bg-green-100 text-green-800 <?php else: ?> bg-red-100 text-red-800 <?php endif; ?> px-3 py-1 rounded-full font-bold">
                                    <?php echo e($product->stock); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?php echo e(route('admin.products.edit', $product->id)); ?>" class="text-blue-600 hover:text-blue-700 font-bold mr-4">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?php echo e(route('admin.products.destroy', $product->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus produk?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="text-red-600 hover:text-red-700 font-bold">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        <?php echo e($products->links()); ?>

    </div>
<?php else: ?>
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-box text-6xl text-gray-300 mb-4"></i>
        <p class="text-2xl font-bold text-gray-600">Belum ada produk</p>
        <p class="text-gray-500 mt-2">Mulai dengan membuat produk baru</p>
        <a href="<?php echo e(route('admin.products.create')); ?>" class="inline-block mt-6 bg-green-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Tambah Produk
        </a>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/admin/products/index.blade.php ENDPATH**/ ?>