@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-green-600 to-green-700 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 1200 600">
            <defs>
                <pattern id="pattern" x="0" y="0" width="100" height="100" patternUnits="userSpaceOnUse">
                    <circle cx="50" cy="50" r="40" fill="none" stroke="white" stroke-width="0.5"/>
                </pattern>
            </defs>
            <rect width="1200" height="600" fill="url(#pattern)"/>
        </svg>
    </div>

    <div class="relative max-w-7xl mx-auto px-4 py-24 sm:py-32">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Text Content -->
            <div class="space-y-8">
                <div>
                    <h1 class="text-5xl md:text-6xl font-bold leading-tight mb-4">
                        Bibit Berkualitas untuk Taman Impianmu
                    </h1>
                    <p class="text-xl text-green-100 leading-relaxed">
                        Jual bibit pilihan berkualitas tinggi - buah segar, rempah aromatik, dan tanaman hias cantik. 
                        Semua dipilih dengan cermat untuk memastikan kesehatan dan pertumbuhan optimal.
                    </p>
                </div>

                <div class="flex gap-4">
                    <a href="{{ route('products.index') }}" class="inline-block bg-white text-green-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-50 transition-colors shadow-lg">
                        <i class="fas fa-shopping-bag mr-2"></i>Belanja Sekarang
                    </a>
                    <a href="#features" class="inline-block border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:bg-opacity-10 transition-colors">
                        <i class="fas fa-arrow-down mr-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 pt-8">
                    <div class="bg-green-500 bg-opacity-20 rounded-lg p-4">
                        <div class="text-3xl font-bold">200+</div>
                        <div class="text-green-100 text-sm">Produk Tersedia</div>
                    </div>
                    <div class="bg-green-500 bg-opacity-20 rounded-lg p-4">
                        <div class="text-3xl font-bold">500+</div>
                        <div class="text-green-100 text-sm">Pelanggan Puas</div>
                    </div>
                    <div class="bg-green-500 bg-opacity-20 rounded-lg p-4">
                        <div class="text-3xl font-bold">100%</div>
                        <div class="text-green-100 text-sm">Kualitas Terjamin</div>
                    </div>
                </div>
            </div>

            <!-- Image -->
            <div class="relative">
                <div class="bg-green-500 rounded-2xl overflow-hidden shadow-2xl">
                    <div class="aspect-square bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                        <i class="fas fa-seedling text-white text-9xl opacity-20"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Features Section -->
<section id="features" class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Mengapa Pilih CYRUS?</h2>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Feature 1 -->
            <div class="bg-white rounded-lg p-8 shadow-md hover:shadow-lg transition-shadow text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2 text-gray-800">Bibit Berkualitas</h3>
                <p class="text-gray-600">Semua bibit dipilih langsung dari kebun terpercaya dan dijamin sehat.</p>
            </div>

            <!-- Feature 2 -->
            <div class="bg-white rounded-lg p-8 shadow-md hover:shadow-lg transition-shadow text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-truck text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2 text-gray-800">Pengiriman Cepat</h3>
                <p class="text-gray-600">Bibit dikirim dengan aman dan cepat langsung ke rumah Anda.</p>
            </div>

            <!-- Feature 3 -->
            <div class="bg-white rounded-lg p-8 shadow-md hover:shadow-lg transition-shadow text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2 text-gray-800">Customer Support</h3>
                <p class="text-gray-600">Tim support siap membantu dengan konsultasi gratis tentang perawatan.</p>
            </div>

            <!-- Feature 4 -->
            <div class="bg-white rounded-lg p-8 shadow-md hover:shadow-lg transition-shadow text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lock text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-2 text-gray-800">Pembayaran Aman</h3>
                <p class="text-gray-600">Pembayaran melalui DANA Transfer dengan sistem yang aman dan terpercaya.</p>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Kategori Produk</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Buah -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all">
                <div class="bg-gradient-to-br from-orange-400 to-orange-600 h-64 flex items-center justify-center">
                    <i class="fas fa-apple-alt text-white text-6xl opacity-20 group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all flex items-center justify-center">
                    <a href="{{ route('products.index', ['category' => 'buah']) }}" class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <h3 class="text-2xl font-bold mb-2">Bibit Buah</h3>
                        <p class="mb-4">Mangga, Jeruk, Belimbing & Lebih</p>
                        <span class="inline-block bg-white text-orange-600 px-6 py-2 rounded-full font-semibold">Lihat Produk</span>
                    </a>
                </div>
            </div>

            <!-- Rempah -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all">
                <div class="bg-gradient-to-br from-amber-400 to-amber-600 h-64 flex items-center justify-center">
                    <i class="fas fa-pepper-hot text-white text-6xl opacity-20 group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all flex items-center justify-center">
                    <a href="{{ route('products.index', ['category' => 'rempah']) }}" class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <h3 class="text-2xl font-bold mb-2">Bibit Rempah</h3>
                        <p class="mb-4">Jahe, Kunyit, Lada & Lebih</p>
                        <span class="inline-block bg-white text-amber-600 px-6 py-2 rounded-full font-semibold">Lihat Produk</span>
                    </a>
                </div>
            </div>

            <!-- Hias -->
            <div class="group relative overflow-hidden rounded-xl shadow-lg hover:shadow-2xl transition-all">
                <div class="bg-gradient-to-br from-pink-400 to-pink-600 h-64 flex items-center justify-center">
                    <i class="fas fa-flower text-white text-6xl opacity-20 group-hover:scale-110 transition-transform"></i>
                </div>
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-40 transition-all flex items-center justify-center">
                    <a href="{{ route('products.index', ['category' => 'hias']) }}" class="text-white text-center opacity-0 group-hover:opacity-100 transition-opacity">
                        <h3 class="text-2xl font-bold mb-2">Tanaman Hias</h3>
                        <p class="mb-4">Monstera, Pothos, Kaktus & Lebih</p>
                        <span class="inline-block bg-white text-pink-600 px-6 py-2 rounded-full font-semibold">Lihat Produk</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-to-r from-green-600 to-green-700 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Siap Memulai Taman Impianmu?</h2>
        <p class="text-xl mb-8 text-green-100">
            Bergabunglah dengan ribuan pelanggan puas yang telah merasakan kualitas bibit dari CYRUS.
        </p>
        <a href="{{ route('products.index') }}" class="inline-block bg-white text-green-600 px-10 py-4 rounded-lg font-bold text-lg hover:bg-gray-50 transition-colors">
            <i class="fas fa-shopping-cart mr-2"></i>Jelajahi Semua Produk
        </a>
    </div>
</section>

@endsection
