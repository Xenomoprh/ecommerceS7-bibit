

<?php $__env->startSection('page-title', 'Edit Produk'); ?>

<?php $__env->startSection('title', 'Edit Produk - Admin Cyrus'); ?>

<?php $__env->startSection('content'); ?>
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Edit Produk: <?php echo e($product->name); ?></h2>

    <form action="<?php echo e(route('admin.products.update', $product->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div>
                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nama Produk *</label>
                    <input type="text" name="name" value="<?php echo e(old('name', $product->name)); ?>" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['name'];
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

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Kategori *</label>
                    <select name="category_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 <?php $__errorArgs = ['category_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="">Pilih Kategori</option>
                        <?php $__currentLoopData = \App\Models\Category::all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $product->category_id) == $category->id): ?> selected <?php endif; ?>><?php echo e($category->name); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <?php $__errorArgs = ['category_id'];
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

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Harga *</label>
                    <input type="number" name="price" step="0.01" value="<?php echo e(old('price', $product->price)); ?>" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 <?php $__errorArgs = ['price'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['price'];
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

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Stok *</label>
                    <input type="number" name="stock" value="<?php echo e(old('stock', $product->stock)); ?>" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 <?php $__errorArgs = ['stock'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['stock'];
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

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Foto Produk (Multiple)</label>
                    <?php if($product->images->isNotEmpty()): ?>
                        <div class="mb-4">
                            <p class="text-gray-700 dark:text-gray-300 font-bold mb-2">Foto Saat Ini:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="relative">
                                        <img src="<?php echo e(asset('storage/' . $image->image_path)); ?>" alt="Product" class="w-full h-24 object-cover rounded-lg border border-gray-300 dark:border-gray-600">
                                        <?php if($image->is_primary): ?>
                                            <div class="absolute top-1 right-1 bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">
                                                <i class="fas fa-star mr-1"></i>Utama
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                    <!-- File Input with Preview -->
                    <div class="mb-3">
                        <label for="images-input" class="block w-full p-4 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:border-green-500 dark:hover:border-green-400 transition bg-gray-50 dark:bg-gray-700">
                            <div class="text-center">
                                <i class="fas fa-cloud-upload-alt text-2xl text-gray-400 dark:text-gray-500 mb-2"></i>
                                <p class="text-gray-700 dark:text-gray-300 font-bold">Klik untuk upload atau drag & drop</p>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">JPG, PNG, WebP - Max 5MB per file</p>
                            </div>
                            <input 
                                id="images-input"
                                type="file" 
                                name="images[]" 
                                accept="image/*" 
                                multiple 
                                class="hidden"
                                onchange="previewImages(event)">
                        </label>
                    </div>

                    <!-- Preview New Images -->
                    <div id="preview-container" class="mb-4 hidden">
                        <p class="text-gray-700 dark:text-gray-300 font-bold mb-2">File Baru:</p>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3" id="preview-grid"></div>
                    </div>

                    <?php if($errors->has('images')): ?>
                        <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-3 mb-3">
                            <p class="text-red-700 dark:text-red-200 text-sm">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <?php $__currentLoopData = $errors->get('images'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div><?php echo e($message); ?></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <?php if($errors->has('images.*')): ?>
                        <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-3 mb-3">
                            <p class="text-red-700 dark:text-red-200 text-sm">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                <?php $__currentLoopData = $errors->get('images.*'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $messages): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div><?php echo e($message); ?></div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <p class="text-gray-600 dark:text-gray-400 text-sm mt-2">
                        <i class="fas fa-info-circle mr-1"></i>Saat Anda upload foto baru, semua foto lama akan digantikan.
                    </p>
                    <p class="text-green-600 dark:text-green-400 text-sm mt-1">
                        <i class="fas fa-check mr-1"></i>Foto akan otomatis dikonversi ke WebP untuk performa lebih baik.
                    </p>
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Deskripsi Produk</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-500 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('description', $product->description)); ?></textarea>
                    <?php $__errorArgs = ['description'];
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
            </div>
        </div>

        <!-- Specifications -->
        <div class="mt-8 pt-8 border-t dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                <i class="fas fa-table mr-2"></i>Spesifikasi Produk
            </h3>

            <div id="specifications" class="space-y-4">
                <?php $__empty_1 = true; $__currentLoopData = $product->specifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $spec): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="specification-row grid grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="specifications[<?php echo e($index); ?>][key]" value="<?php echo e($spec->key); ?>" placeholder="Contoh: Tinggi Bibit" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                        </div>
                        <div class="flex gap-2">
                            <input type="text" name="specifications[<?php echo e($index); ?>][value]" value="<?php echo e($spec->value); ?>" placeholder="Contoh: 20-30 cm" class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                            <button type="button" onclick="removeSpecification(event)" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="specification-row grid grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="specifications[0][key]" placeholder="Contoh: Tinggi Bibit" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                        </div>
                        <div class="flex gap-2">
                            <input type="text" name="specifications[0][value]" placeholder="Contoh: 20-30 cm" class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                            <button type="button" onclick="removeSpecification(event)" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <button type="button" onclick="addSpecification()" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                <i class="fas fa-plus mr-2"></i>Tambah Spesifikasi
            </button>
        </div>

        <!-- Submit -->
        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
            <a href="<?php echo e(route('admin.products.index')); ?>" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-lg transition">
                <i class="fas fa-times mr-2"></i>Batal
            </a>
        </div>
    </form>
</div>

<script>
let specCount = <?php echo e($product->specifications->count()); ?>;

function addSpecification() {
    const container = document.getElementById('specifications');
    const html = `
        <div class="specification-row grid grid-cols-2 gap-4">
            <div>
                <input type="text" name="specifications[${specCount}][key]" placeholder="Contoh: Tinggi Bibit" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
            </div>
            <div class="flex gap-2">
                <input type="text" name="specifications[${specCount}][value]" placeholder="Contoh: 20-30 cm" class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                <button type="button" onclick="removeSpecification(event)" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    specCount++;
}

function removeSpecification(event) {
    const row = event.target.closest('.specification-row');
    row.remove();
}

// Image preview and form submission tracking
function previewImages(event) {
    const files = event.target.files;
    const container = document.getElementById('preview-container');
    const grid = document.getElementById('preview-grid');
    
    console.log('[File Input] User selected files:', files.length);
    
    if (files.length === 0) {
        container.classList.add('hidden');
        return;
    }
    
    grid.innerHTML = '';
    container.classList.remove('hidden');
    
    Array.from(files).forEach((file, index) => {
        console.log(`[File ${index}] Name: ${file.name}, Size: ${file.size} bytes, Type: ${file.type}`);
        
        const reader = new FileReader();
        reader.onload = function(e) {
            const div = document.createElement('div');
            div.className = 'relative';
            div.innerHTML = `
                <img src="${e.target.result}" alt="Preview ${index}" class="w-full h-24 object-cover rounded-lg border border-gray-300 dark:border-gray-600">
                <span class="absolute top-1 right-1 bg-blue-500 text-white px-2 py-1 rounded text-xs font-bold">${index + 1}</span>
            `;
            grid.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
}

// Track form submission
const form = document.querySelector('form');
if (form) {
    form.addEventListener('submit', function(event) {
        const filesInput = document.getElementById('images-input');
        const files = filesInput.files;
        
        console.log('[Form Submit] Starting form submission...');
        console.log('[Form Submit] Files selected:', files.length);
        
        if (files.length > 0) {
            const formData = new FormData(form);
            console.log('[Form Submit] FormData entries:');
            for (let [key, value] of formData.entries()) {
                if (key === 'images[]') {
                    console.log(`  - ${key}: File (${value.size} bytes)`);
                } else {
                    console.log(`  - ${key}: ${value}`);
                }
            }
        }
        
        console.log('[Form Submit] Form submitting to:', form.action);
        console.log('[Form Submit] Method:', form.method);
        console.log('[Form Submit] Enctype:', form.enctype);
    });
}

// Drag and drop support
const fileInput = document.getElementById('images-input');
if (fileInput) {
    const dropZone = fileInput.parentElement;
    
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, preventDefaults, false);
    });
    
    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }
    
    ['dragenter', 'dragover'].forEach(eventName => {
        dropZone.addEventListener(eventName, highlight, false);
    });
    
    ['dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, unhighlight, false);
    });
    
    function highlight(e) {
        dropZone.classList.add('border-green-500', 'dark:border-green-400', 'bg-green-50', 'dark:bg-green-900');
    }
    
    function unhighlight(e) {
        dropZone.classList.remove('border-green-500', 'dark:border-green-400', 'bg-green-50', 'dark:bg-green-900');
    }
    
    dropZone.addEventListener('drop', handleDrop, false);
    
    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        console.log('[Drag & Drop] Files dropped:', files.length);
        fileInput.files = files;
        
        // Trigger preview
        previewImages({target: {files: files}});
    }
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>