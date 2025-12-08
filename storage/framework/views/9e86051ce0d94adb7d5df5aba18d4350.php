

<?php $__env->startSection('page-title', 'Kategori Produk'); ?>

<?php $__env->startSection('title', 'Kategori - Admin Cyrus'); ?>

<?php $__env->startSection('content'); ?>
<div class="mb-8">
    <a href="<?php echo e(route('admin.categories.create')); ?>" class="bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 inline-block">
        <i class="fas fa-plus mr-2"></i>Tambah Kategori Baru
    </a>
</div>

<?php if($categories->count() > 0): ?>
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left">Nama Kategori</th>
                        <th class="px-6 py-3 text-left">Slug</th>
                        <th class="px-6 py-3 text-left">Deskripsi</th>
                        <th class="px-6 py-3 text-left">Jumlah Produk</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-bold text-gray-900"><?php echo e($category->name); ?></td>
                            <td class="px-6 py-4 text-gray-700"><?php echo e($category->slug); ?></td>
                            <td class="px-6 py-4 text-gray-600"><?php echo e(Str::limit($category->description, 50)); ?></td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-bold">
                                    <?php echo e($category->products()->count()); ?>

                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="<?php echo e(route('admin.categories.edit', $category->id)); ?>" class="text-blue-600 hover:text-blue-700 font-bold mr-4">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="<?php echo e(route('admin.categories.destroy', $category->id)); ?>" method="POST" class="inline" onsubmit="return confirm('Hapus kategori?')">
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
<?php else: ?>
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-list text-6xl text-gray-300 mb-4"></i>
        <p class="text-2xl font-bold text-gray-600">Belum ada kategori</p>
        <p class="text-gray-500 mt-2">Mulai dengan membuat kategori baru</p>
        <a href="<?php echo e(route('admin.categories.create')); ?>" class="inline-block mt-6 bg-green-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Tambah Kategori
        </a>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>