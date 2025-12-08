@extends('layouts.app')

@section('title', 'Produk - Cyrus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">
            <i class="fas fa-leaf text-green-600 mr-2"></i>Produk Kami
        </h1>
        <p class="text-gray-600 dark:text-gray-400">Pilih bibit berkualitas untuk kebutuhan Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Sidebar Filter -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                    <i class="fas fa-filter mr-2"></i>Filter
                </h2>

                <form method="GET" action="{{ route('products.index') }}" class="space-y-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Cari Produk</label>
                        <input type="text" name="search" value="{{ request('search') }}" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600 placeholder-gray-500 dark:placeholder-gray-400" placeholder="Nama produk...">
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Kategori</label>
                        <select name="category" class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" @if(request('category') == $category->slug) selected @endif>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-lg transition">
                        <i class="fas fa-search mr-2"></i>Cari
                    </button>
                </form>

                @if(request('search') || request('category'))
                    <a href="{{ route('products.index') }}" class="block mt-4 text-center text-green-600 hover:text-green-700 dark:text-green-400 dark:hover:text-green-300 font-bold transition">
                        <i class="fas fa-times mr-2"></i>Hapus Filter
                    </a>
                @endif
            </div>
        </div>

        <!-- Products Grid -->
        <div class="lg:col-span-3">
            @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                            <!-- Product Image -->
                            <div class="relative h-48 bg-gray-200 dark:bg-gray-700 flex items-center justify-center overflow-hidden">
                                @if($product->images->isNotEmpty())
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @elseif($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fas fa-image text-4xl text-gray-400 dark:text-gray-500"></i>
                                @endif
                                <!-- Sold Badge -->
                                <div class="absolute top-2 right-2 bg-red-500 text-white px-3 py-1 rounded-full text-sm font-bold shadow-lg">
                                    <i class="fas fa-fire mr-1"></i>Terjual {{ $product->total_sold }}
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-4">
                                <div class="mb-2">
                                    <span class="inline-block bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-3 py-1 rounded-full text-sm font-bold">
                                        {{ $product->category->name }}
                                    </span>
                                </div>

                                <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">{{ $product->name }}</h3>

                                <p class="text-gray-600 dark:text-gray-400 text-sm mb-4 line-clamp-2">{{ $product->description }}</p>

                                <div class="flex justify-between items-center mb-4">
                                    <span class="text-2xl font-bold text-green-600">
                                        Rp{{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-sm text-gray-500 dark:text-gray-400">
                                        <i class="fas fa-box mr-1"></i>{{ $product->stock }} stok
                                    </span>
                                </div>

                                <a href="{{ route('products.show', $product->slug) }}" class="block w-full bg-green-600 hover:bg-green-700 text-white text-center font-bold py-2 rounded-lg transition">
                                    <i class="fas fa-eye mr-2"></i>Lihat Detail
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-12 text-center">
                    <i class="fas fa-box-open text-6xl text-gray-300 dark:text-gray-600 mb-4"></i>
                    <p class="text-2xl font-bold text-gray-600 dark:text-gray-300">Produk tidak ditemukan</p>
                    <p class="text-gray-500 dark:text-gray-400 mt-2">Coba ubah filter Anda atau lihat produk lainnya</p>
                    <a href="{{ route('products.index') }}" class="inline-block mt-4 bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg transition">
                        <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
