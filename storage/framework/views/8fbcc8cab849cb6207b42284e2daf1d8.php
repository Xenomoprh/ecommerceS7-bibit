<!DOCTYPE html>
<html lang="id" class="<?php echo e(auth()->check() && auth()->user()->theme_preference === 'dark' ? 'dark' : (auth()->check() && auth()->user()->theme_preference === 'auto' ? '' : '')); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Admin - Cyrus'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Apply dark mode based on user preference
        <?php if(auth()->check()): ?>
            const themePreference = '<?php echo e(auth()->user()->theme_preference); ?>';
            if (themePreference === 'dark') {
                document.documentElement.classList.add('dark');
            } else if (themePreference === 'auto') {
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    document.documentElement.classList.add('dark');
                }
            } else {
                document.documentElement.classList.remove('dark');
            }
        <?php endif; ?>
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            pointer-events: none;
        }

        .toast {
            pointer-events: auto;
            margin-bottom: 10px;
            animation: slideInRight 0.3s ease-out forwards;
            min-width: 300px;
            max-width: 400px;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .toast-exit {
            animation: slideOutRight 0.3s ease-in forwards;
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(400px);
                opacity: 0;
            }
        }

        .toast-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-left: 4px solid #047857;
        }

        .toast-error {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            border-left: 4px solid #991b1b;
        }

        .toast-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            border-left: 4px solid #b45309;
        }

        .toast-info {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border-left: 4px solid #1e40af;
        }

        /* Dark Mode Transitions */
        html {
            transition: background-color 0.3s ease, color 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white transition-colors duration-300">
    <!-- Toast Notification Container -->
    <div class="toast-container" id="toastContainer"></div>

    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gray-900 dark:bg-gray-800 text-white shadow-lg">
            <div class="p-6 border-b border-gray-700 dark:border-gray-600">
                <h1 class="text-2xl font-bold">
                    <i class="fas fa-leaf mr-2 text-green-400"></i>CYRUS Admin
                </h1>
            </div>

            <nav class="mt-6 space-y-2">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="block px-6 py-3 hover:bg-gray-800 dark:hover:bg-gray-700 transition <?php if(Route::currentRouteName() === 'admin.dashboard'): ?> bg-green-600 <?php endif; ?>">
                    <i class="fas fa-chart-line mr-3"></i>Dashboard
                </a>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="block px-6 py-3 hover:bg-gray-800 dark:hover:bg-gray-700 transition <?php if(str_contains(Route::currentRouteName(), 'orders')): ?> bg-green-600 <?php endif; ?>">
                    <i class="fas fa-shopping-bag mr-3"></i>Pesanan
                </a>
                <a href="<?php echo e(route('admin.categories.index')); ?>" class="block px-6 py-3 hover:bg-gray-800 dark:hover:bg-gray-700 transition <?php if(str_contains(Route::currentRouteName(), 'categories')): ?> bg-green-600 <?php endif; ?>">
                    <i class="fas fa-list mr-3"></i>Kategori
                </a>
                <a href="<?php echo e(route('admin.products.index')); ?>" class="block px-6 py-3 hover:bg-gray-800 dark:hover:bg-gray-700 transition <?php if(str_contains(Route::currentRouteName(), 'products')): ?> bg-green-600 <?php endif; ?>">
                    <i class="fas fa-box mr-3"></i>Produk
                </a>
                <a href="<?php echo e(route('settings.index')); ?>" class="block px-6 py-3 hover:bg-gray-800 dark:hover:bg-gray-700 transition">
                    <i class="fas fa-cog mr-3"></i>Pengaturan
                </a>
                <hr class="my-4 border-gray-700 dark:border-gray-600">
                <form action="<?php echo e(route('logout')); ?>" method="POST" class="px-6">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full text-left py-3 hover:bg-gray-800 dark:hover:bg-gray-700 transition">
                        <i class="fas fa-sign-out-alt mr-3"></i>Logout
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 overflow-auto">
            <!-- Top Bar -->
            <div class="bg-white dark:bg-gray-800 shadow-md p-4 border-b dark:border-gray-700">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white"><?php echo $__env->yieldContent('page-title', 'Admin Panel'); ?></h2>
                    <div class="flex items-center gap-3">
                        <span class="text-gray-700 dark:text-gray-300"><?php echo e(auth()->user()->name); ?></span>
                        <!-- Avatar Circle -->
                        <div class="w-10 h-10 bg-green-200 dark:bg-green-700 rounded-full flex items-center justify-center font-bold text-green-800 dark:text-green-200 border-2 border-green-300 dark:border-green-600 shadow-sm">
                            <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="p-6">
                <?php echo $__env->yieldContent('content'); ?>
            </div>
        </div>
    </div>

    <!-- Toast Script -->
    <script>
        // Toast Helper
        const showToast = (message, type = 'success', duration = 5000) => {
            const container = document.getElementById('toastContainer');
            
            const toast = document.createElement('div');
            toast.className = `toast toast-${type} rounded-lg shadow-lg p-4 flex items-start gap-3`;
            
            // Icon mapping
            const icons = {
                'success': '<i class="fas fa-check-circle text-xl"></i>',
                'error': '<i class="fas fa-exclamation-circle text-xl"></i>',
                'warning': '<i class="fas fa-exclamation-triangle text-xl"></i>',
                'info': '<i class="fas fa-info-circle text-xl"></i>'
            };
            
            toast.innerHTML = `
                <div class="flex-shrink-0">
                    ${icons[type] || icons['info']}
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-sm">${message}</p>
                </div>
                <button onclick="this.parentElement.parentElement.classList.add('toast-exit'); setTimeout(() => this.parentElement.parentElement.remove(), 300)" class="flex-shrink-0 text-white hover:opacity-80 transition">
                    <i class="fas fa-times"></i>
                </button>
            `;
            
            container.appendChild(toast);
            
            // Auto remove after duration
            if (duration > 0) {
                setTimeout(() => {
                    toast.classList.add('toast-exit');
                    setTimeout(() => toast.remove(), 300);
                }, duration);
            }
        };
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\ecommerceS7\resources\views/admin/layout.blade.php ENDPATH**/ ?>