<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Cyrus - Penjualan Bibit'); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // CRITICAL: Apply theme IMMEDIATELY before any rendering
        (function() {
            <?php if(auth()->check()): ?>
                const userTheme = '<?php echo e(auth()->user()->theme_preference ?? "light"); ?>';
            <?php else: ?>
                const userTheme = 'light';
            <?php endif; ?>
            
            const htmlEl = document.documentElement;
            
            // Remove all theme classes first
            htmlEl.classList.remove('dark');
            
            // Apply user preference
            if (userTheme === 'dark') {
                htmlEl.classList.add('dark');
            } else if (userTheme === 'auto') {
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    htmlEl.classList.add('dark');
                }
            }
            // light theme - no class needed
        })();
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php echo $__env->yieldPushContent('styles'); ?>
    <style>
        .navbar-sticky {
            position: sticky;
            top: 0;
            z-index: 50;
        }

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
<body class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-white transition-colors duration-300">
    <!-- Toast Notification Container -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- Navigation -->
    <nav class="navbar-sticky bg-green-600 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="<?php echo e(route('home')); ?>" class="text-white font-bold text-2xl">
                        <i class="fas fa-leaf mr-2"></i>CYRUS
                    </a>
                </div>

                <!-- Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?php echo e(route('home')); ?>" class="text-white hover:text-green-100">Home</a>
                    <a href="<?php echo e(route('products.index')); ?>" class="text-white hover:text-green-100">
                        <i class="fas fa-shopping-bag mr-1"></i>Belanja
                    </a>
                    
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(auth()->user()->isAdmin()): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-white hover:text-green-100">
                                <i class="fas fa-cog mr-1"></i>Admin
                            </a>
                        <?php endif; ?>
                        
                        <a href="<?php echo e(route('cart.index')); ?>" class="text-white hover:text-green-100">
                            <i class="fas fa-shopping-cart mr-1"></i>Keranjang
                        </a>
                        
                        <a href="<?php echo e(route('orders.index')); ?>" class="text-white hover:text-green-100">
                            <i class="fas fa-box mr-1"></i>Pesanan
                        </a>

                        <div class="flex items-center space-x-2">
                            <div class="relative">
                                <button id="userMenuBtn" class="flex items-center space-x-2 hover:opacity-80 transition p-2 rounded-lg hover:bg-green-700">
                                    <!-- Avatar Circle -->
                                    <div class="w-9 h-9 bg-green-200 dark:bg-green-600 rounded-full flex items-center justify-center font-bold text-sm text-green-800 dark:text-green-100 border-2 border-white dark:border-green-500 flex-shrink-0">
                                        <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                                    </div>
                                    <!-- Name and Dropdown Icon -->
                                    <div class="text-white flex items-center hidden sm:flex">
                                        <span class="mr-1 text-sm"><?php echo e(auth()->user()->name); ?></span>
                                        <i class="fas fa-chevron-down text-xs"></i>
                                    </div>
                                </button>
                                
                                <!-- Dropdown Menu -->
                                <div id="userDropdown" class="hidden absolute right-0 mt-1 w-64 bg-white dark:bg-gray-800 rounded-lg shadow-2xl py-2 z-50">
                                    <!-- User Info Header -->
                                    <div class="px-4 py-4 border-b dark:border-gray-700 bg-gray-50 dark:bg-gray-900 rounded-t-lg">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-14 h-14 bg-green-200 dark:bg-green-600 rounded-full flex items-center justify-center font-bold text-xl text-green-800 dark:text-green-100 border-3 border-green-400 dark:border-green-500 flex-shrink-0">
                                                <?php echo e(strtoupper(substr(auth()->user()->name, 0, 1))); ?>

                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-gray-900 dark:text-white truncate"><?php echo e(auth()->user()->name); ?></p>
                                                <p class="text-xs text-gray-600 dark:text-gray-400 truncate"><?php echo e(auth()->user()->email); ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Menu Items -->
                                    <a href="<?php echo e(route('settings.index')); ?>" class="flex items-center px-4 py-3 text-gray-800 dark:text-gray-300 hover:bg-green-50 dark:hover:bg-gray-700 transition">
                                        <i class="fas fa-cog mr-3 text-green-600 w-5"></i>
                                        <span>Pengaturan</span>
                                    </a>
                                    
                                    <?php if(auth()->user()->isAdmin()): ?>
                                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center px-4 py-3 text-gray-800 dark:text-gray-300 hover:bg-blue-50 dark:hover:bg-gray-700 transition">
                                            <i class="fas fa-chart-bar mr-3 text-blue-600 w-5"></i>
                                            <span>Dashboard Admin</span>
                                        </a>
                                    <?php endif; ?>
                                    
                                    <div class="my-1 border-t dark:border-gray-700"></div>
                                    
                                    <form action="<?php echo e(route('logout')); ?>" method="POST">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="w-full flex items-center px-4 py-3 text-gray-800 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-gray-700 transition">
                                            <i class="fas fa-sign-out-alt mr-3 text-red-600 w-5"></i>
                                            <span>Logout</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="text-white hover:text-green-100">Login</a>
                        <a href="<?php echo e(route('register.form')); ?>" class="bg-white text-green-600 px-4 py-2 rounded-lg hover:bg-green-50">
                            Daftar
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <?php echo $__env->yieldContent('content'); ?>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-lg font-bold mb-4"><i class="fas fa-leaf mr-2"></i>CYRUS</h3>
                    <p class="text-gray-400">Penjualan bibit berkualitas: Buah, Rempah, dan Hias</p>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Informasi</h4>
                    <ul class="text-gray-400 space-y-2">
                        <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-white">Kebijakan Privasi</a></li>
                        <li><a href="#" class="hover:text-white">Syarat & Ketentuan</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-bold mb-4">Hubungi Kami</h4>
                    <p class="text-gray-400 mb-2"><i class="fas fa-phone mr-2"></i>+62 XXX-XXXX-XXXX</p>
                    <p class="text-gray-400"><i class="fas fa-envelope mr-2"></i>info@cyrus.com</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2024 CYRUS. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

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

        // Auto-show Laravel session messages
        <?php if(session('success')): ?>
            showToast('<?php echo e(session('success')); ?>', 'success');
        <?php endif; ?>

        <?php if(session('error')): ?>
            showToast('<?php echo e(session('error')); ?>', 'error');
        <?php endif; ?>

        <?php if(session('warning')): ?>
            showToast('<?php echo e(session('warning')); ?>', 'warning');
        <?php endif; ?>

        <?php if(session('info')): ?>
            showToast('<?php echo e(session('info')); ?>', 'info');
        <?php endif; ?>

        // User Menu Dropdown Handler
        const userMenuBtn = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');

        if (userMenuBtn && userDropdown) {
            // Toggle dropdown on button click
            userMenuBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('hidden');
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', (e) => {
                if (!userMenuBtn.contains(e.target) && !userDropdown.contains(e.target)) {
                    userDropdown.classList.add('hidden');
                }
            });

            // Close dropdown when a link is clicked
            userDropdown.querySelectorAll('a, button').forEach(el => {
                el.addEventListener('click', () => {
                    userDropdown.classList.add('hidden');
                });
            });
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\ecommerceS7\resources\views/layouts/app.blade.php ENDPATH**/ ?>