<!-- filepath: resources/views/landing.blade.php -->


<?php $__env->startSection('title', 'Beranda - Cyrus Bibit Berkualitas'); ?>

<?php $__env->startPush('styles'); ?>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section with Image -->
<section class="relative bg-white dark:bg-gray-900 overflow-hidden pt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-screen">
            <!-- Left Content -->
            <div class="space-y-8" data-aos="fade-right" data-aos-duration="1000">
                <div class="space-y-4">
                    <span class="inline-block bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-4 py-2 rounded-full text-sm font-semibold">
                        🌱 Bibit Pilihan Premium
                    </span>
                    <h1 class="text-6xl lg:text-7xl font-bold text-gray-900 dark:text-white leading-tight">
                        Wujudkan Taman <span class="text-green-600">Impianmu</span>
                    </h1>
                    <p class="text-xl text-gray-600 dark:text-gray-300 leading-relaxed max-w-lg">
                        Dapatkan bibit berkualitas premium: Buah segar yang lezat, Rempah aromatik yang wangi, dan Tanaman hias yang memukau. 
                        Semua dipilih dengan cermat langsung dari kebun terpercaya untuk kesuksesan tanamanmu.
                    </p>
                </div>

                <!-- CTA Buttons -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center justify-center bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-8 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300">
                        <i class="fas fa-shopping-bag mr-2"></i>Belanja Sekarang
                    </a>
                    <a href="#kategori" class="inline-flex items-center justify-center border-2 border-green-600 text-green-600 hover:bg-green-50 dark:hover:bg-gray-800 font-bold py-4 px-8 rounded-lg transition-all duration-300">
                        <i class="fas fa-arrow-down mr-2"></i>Jelajahi Produk
                    </a>
                </div>

                <!-- Trust Badges -->
                <div class="grid grid-cols-3 gap-4 pt-8">
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-100 dark:bg-green-900">
                                <i class="fas fa-check text-green-600 text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900 dark:text-white">200+</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Produk Aktif</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-100 dark:bg-green-900">
                                <i class="fas fa-users text-green-600 text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900 dark:text-white">5K+</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Pelanggan Puas</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="flex-shrink-0">
                            <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-100 dark:bg-green-900">
                                <i class="fas fa-star text-green-600 text-xl"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-gray-900 dark:text-white">4.9★</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400">Rating Terbaik</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Image Section -->
            <div class="relative h-full hidden lg:flex items-center justify-center" data-aos="fade-left" data-aos-duration="1000">
                <div class="relative w-full aspect-square">
                    <!-- Decorative Elements -->
                    <div class="absolute top-0 right-0 w-72 h-72 bg-green-100 dark:bg-green-900 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob"></div>
                    <div class="absolute -bottom-8 left-20 w-72 h-72 bg-yellow-100 dark:bg-yellow-900 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-2000"></div>
                    <div class="absolute -bottom-8 right-20 w-72 h-72 bg-pink-100 dark:bg-pink-900 rounded-full mix-blend-multiply filter blur-3xl opacity-70 animate-blob animation-delay-4000"></div>

                    <!-- Main Image -->
                    <div class="relative z-10">
                        <img src="<?php echo e(asset('images/hero-plants.jpg')); ?>" alt="Bibit Berkualitas" class="w-full h-full object-cover rounded-3xl shadow-2xl" loading="lazy">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Curved Divider -->
    <div class="absolute bottom-0 left-0 right-0">
        <svg class="w-full h-32 text-gray-50 dark:text-gray-800" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M0,50 Q300,100 600,100 T1200,50 L1200,120 L0,120 Z" fill="currentColor"></path>
        </svg>
    </div>
</section>

<!-- Features Section -->
<section class="bg-gray-50 dark:bg-gray-800 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-5xl font-bold text-gray-900 dark:text-white mb-4">Mengapa Pilih CYRUS?</h2>
            <p class="text-xl text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                Kami berkomitmen memberikan pengalaman terbaik dalam setiap transaksi
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="group bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-md hover:shadow-2xl hover:scale-105 transition-all duration-300" data-aos="fade-up" data-aos-delay="100">
                <div class="relative mb-6">
                    <div class="absolute inset-0 bg-green-100 dark:bg-green-900 rounded-full blur opacity-75 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative w-16 h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-leaf text-white text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white text-center mb-3">Bibit Premium</h3>
                <p class="text-gray-600 dark:text-gray-400 text-center text-sm">
                    Dipilih langsung dari kebun terpercaya, sehat dan siap tumbuh optimal
                </p>
            </div>

            <!-- Feature 2 -->
            <div class="group bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-md hover:shadow-2xl hover:scale-105 transition-all duration-300" data-aos="fade-up" data-aos-delay="200">
                <div class="relative mb-6">
                    <div class="absolute inset-0 bg-blue-100 dark:bg-blue-900 rounded-full blur opacity-75 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-shipping-fast text-white text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white text-center mb-3">Pengiriman Aman</h3>
                <p class="text-gray-600 dark:text-gray-400 text-center text-sm">
                    Dikemas dengan aman melalui kurir terpercaya JNT, JNE, Pos Indonesia, SiCepat
                </p>
            </div>

            <!-- Feature 3 -->
            <div class="group bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-md hover:shadow-2xl hover:scale-105 transition-all duration-300" data-aos="fade-up" data-aos-delay="300">
                <div class="relative mb-6">
                    <div class="absolute inset-0 bg-purple-100 dark:bg-purple-900 rounded-full blur opacity-75 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative w-16 h-16 bg-purple-600 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-headset text-white text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white text-center mb-3">Konsultasi Gratis</h3>
                <p class="text-gray-600 dark:text-gray-400 text-center text-sm">
                    Tim expert siap membantu konsultasi perawatan dan cara menanam dengan benar
                </p>
            </div>

            <!-- Feature 4 -->
            <div class="group bg-white dark:bg-gray-900 rounded-2xl p-8 shadow-md hover:shadow-2xl hover:scale-105 transition-all duration-300" data-aos="fade-up" data-aos-delay="400">
                <div class="relative mb-6">
                    <div class="absolute inset-0 bg-red-100 dark:bg-red-900 rounded-full blur opacity-75 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative w-16 h-16 bg-red-600 rounded-full flex items-center justify-center mx-auto">
                        <i class="fas fa-lock text-white text-2xl"></i>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white text-center mb-3">Pembayaran Aman</h3>
                <p class="text-gray-600 dark:text-gray-400 text-center text-sm">
                    Transfer DANA yang aman dengan verifikasi manual dari admin kami
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="kategori" class="py-20 bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-5xl font-bold text-gray-900 dark:text-white mb-4">Kategori Bibit Kami</h2>
            <p class="text-xl text-gray-600 dark:text-gray-400">
                Pilih dari berbagai kategori bibit berkualitas tinggi
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Buah Card -->
            <div class="group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 h-96" data-aos="fade-up" data-aos-delay="100">
                <!-- Image Background -->
                <img src="<?php echo e(asset('images/category-buah.jpg')); ?>" alt="Bibit Buah" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" loading="lazy">
                
                <!-- Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-70 group-hover:opacity-80 transition-opacity"></div>
                
                <!-- Content -->
                <div class="absolute inset-0 flex flex-col justify-end p-8 text-white transform group-hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-orange-500 rounded-full flex items-center justify-center mb-4 shadow-lg">
                        <i class="fas fa-apple-alt text-white text-2xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-2">Bibit Buah</h3>
                    <p class="text-orange-100 mb-4">Mangga, Jeruk, Pepaya, Belimbing & Lebih</p>
                    <a href="<?php echo e(route('products.index', ['category' => 'Buah'])); ?>" class="inline-flex items-center text-white font-semibold hover:text-orange-300 transition-colors">
                        Lihat Koleksi <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>

            <!-- Rempah Card -->
            <div class="group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 h-96" data-aos="fade-up" data-aos-delay="200">
                <!-- Image Background -->
                <img src="<?php echo e(asset('images/category-rempah.jpg')); ?>" alt="Bibit Rempah" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" loading="lazy">
                
                <!-- Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-70 group-hover:opacity-80 transition-opacity"></div>
                
                <!-- Content -->
                <div class="absolute inset-0 flex flex-col justify-end p-8 text-white transform group-hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-amber-500 rounded-full flex items-center justify-center mb-4 shadow-lg">
                        <i class="fas fa-pepper-hot text-white text-2xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-2">Bibit Rempah</h3>
                    <p class="text-amber-100 mb-4">Jahe, Kunyit, Lada, Cengkeh & Lebih</p>
                    <a href="<?php echo e(route('products.index', ['category' => 'Rempah'])); ?>" class="inline-flex items-center text-white font-semibold hover:text-amber-300 transition-colors">
                        Lihat Koleksi <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>

            <!-- Hias Card -->
            <div class="group relative overflow-hidden rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-300 h-96" data-aos="fade-up" data-aos-delay="300">
                <!-- Image Background -->
                <img src="<?php echo e(asset('images/category-hias.jpg')); ?>" alt="Tanaman Hias" class="absolute inset-0 w-full h-full object-cover group-hover:scale-110 transition-transform duration-300" loading="lazy">
                
                <!-- Overlay -->
                <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent opacity-70 group-hover:opacity-80 transition-opacity"></div>
                
                <!-- Content -->
                <div class="absolute inset-0 flex flex-col justify-end p-8 text-white transform group-hover:scale-105 transition-transform duration-300">
                    <div class="w-16 h-16 bg-pink-500 rounded-full flex items-center justify-center mb-4 shadow-lg">
                        <i class="fas fa-clover text-white text-2xl"></i>
                    </div>
                    <h3 class="text-3xl font-bold mb-2">Tanaman Hias</h3>
                    <p class="text-pink-100 mb-4">Monstera, Pothos, Kaktus, Bunga & Lebih</p>
                    <a href="<?php echo e(route('products.index', ['category' => 'Hias'])); ?>" class="inline-flex items-center text-white font-semibold hover:text-pink-300 transition-colors">
                        Lihat Koleksi <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="bg-gradient-to-r from-green-600 to-green-700 dark:from-green-900 dark:to-green-800 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" data-aos="fade-up">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="text-center text-white">
                <div class="text-5xl font-bold mb-2"><?php echo e(\App\Models\Product::count()); ?>+</div>
                <p class="text-lg text-green-100">Produk Berkualitas</p>
            </div>
            <div class="text-center text-white">
                <div class="text-5xl font-bold mb-2"><?php echo e(\App\Models\Order::where('status', 'delivered')->count()); ?>+</div>
                <p class="text-lg text-green-100">Pesanan Terselesaikan</p>
            </div>
            <div class="text-center text-white">
                <div class="text-5xl font-bold mb-2"><?php echo e(\App\Models\User::where('id', '!=', 1)->count()); ?>+</div>
                <p class="text-lg text-green-100">Pelanggan Puas</p>
            </div>
            <div class="text-center text-white">
                <div class="text-5xl font-bold mb-2"><?php echo e(\App\Models\Category::count()); ?></div>
                <p class="text-lg text-green-100">Kategori Bibit</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Final Section -->
<section class="bg-white dark:bg-gray-900 py-20">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="fade-up">
        <h2 class="text-5xl font-bold text-gray-900 dark:text-white mb-6">
            Siap Memulai Petualangan Berkebun?
        </h2>
        <p class="text-xl text-gray-600 dark:text-gray-400 mb-10 max-w-2xl mx-auto">
            Bergabunglah dengan ribuan pelanggan kami yang telah merasakan kepuasan berbelanja bibit berkualitas tinggi dari CYRUS. 
            Dapatkan bibit impian Anda hari ini!
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="<?php echo e(route('products.index')); ?>" class="inline-flex items-center justify-center bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800 text-white font-bold py-4 px-10 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300">
                <i class="fas fa-shopping-bag mr-2"></i>Mulai Berbelanja
            </a>
            <a href="#kategori" class="inline-flex items-center justify-center border-2 border-green-600 text-green-600 hover:bg-green-50 dark:hover:bg-gray-800 font-bold py-4 px-10 rounded-lg transition-all duration-300">
                <i class="fas fa-search mr-2"></i>Jelajahi Katalog
            </a>
        </div>
    </div>
</section>

<!-- Add animation styles -->
<style>
    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(30px, -50px) scale(1.1); }
        66% { transform: translate(-20px, 20px) scale(0.9); }
    }

    .animate-blob {
        animation: blob 7s infinite;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }

    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>

<?php $__env->startPush('scripts'); ?>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800,
        });
    </script>
<?php $__env->stopPush(); ?>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\laragon\www\ecommerceS7\resources\views/landing.blade.php ENDPATH**/ ?>