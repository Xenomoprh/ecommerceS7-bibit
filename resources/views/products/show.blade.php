@extends('layouts.app')

@section('title', $product->name . ' - Cyrus')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-8">
        <a href="{{ route('home') }}" class="text-green-600 hover:text-green-700 font-bold">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Produk
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
        <!-- Product Images Gallery -->
        <div>
            <!-- Main Image -->
            <div class="flex items-center justify-center bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden h-96 mb-4 cursor-pointer group relative" onclick="openLightbox(0)">
                @if($product->images->count() > 0)
                    <img id="mainImage" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:opacity-80 transition">
                @elseif($product->image)
                    <img id="mainImage" src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:opacity-80 transition">
                @else
                    <i class="fas fa-image text-6xl text-gray-400 dark:text-gray-500"></i>
                @endif
                <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition">
                    <div class="bg-black bg-opacity-50 rounded-full p-4">
                        <i class="fas fa-search-plus text-white text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- Thumbnail Gallery -->
            @if($product->images->count() > 1)
                <div class="grid grid-cols-5 gap-2">
                    @foreach($product->images as $index => $image)
                        <div class="h-20 bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden cursor-pointer border-2 border-transparent hover:border-green-500 transition" onclick="changeImage('{{ asset('storage/' . $image->image_path) }}', {{ $index }})">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="Thumbnail" class="w-full h-full object-cover">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Lightbox Modal -->
        <div id="lightbox" class="hidden fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4">
            <div class="relative w-full max-w-4xl">
                <!-- Close Button -->
                <button onclick="closeLightbox()" class="absolute -top-10 right-0 text-white text-3xl hover:text-gray-300 transition z-50">
                    <i class="fas fa-times"></i>
                </button>

                <!-- Main Image -->
                <div class="flex items-center justify-center bg-black rounded-lg overflow-hidden max-h-[80vh]">
                    <img id="lightboxImage" src="" alt="Product" class="max-w-full max-h-[80vh] object-contain">
                </div>

                <!-- Navigation Buttons -->
                <div class="flex items-center justify-between mt-4 gap-4">
                    <button onclick="prevImage()" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition flex items-center gap-2">
                        <i class="fas fa-chevron-left"></i> Sebelumnya
                    </button>
                    
                    <div class="text-white text-center">
                        <span id="imageCounter">1</span> / <span id="imageTotal">1</span>
                    </div>

                    <button onclick="nextImage()" class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-3 rounded-lg transition flex items-center gap-2">
                        Selanjutnya <i class="fas fa-chevron-right"></i>
                    </button>
                </div>

                <!-- Thumbnail Strip -->
                <div class="flex gap-2 mt-4 overflow-x-auto pb-2">
                    @foreach($product->images as $index => $image)
                        <img 
                            src="{{ asset('storage/' . $image->image_path) }}" 
                            alt="Thumbnail" 
                            class="h-16 rounded-lg cursor-pointer border-2 border-transparent hover:border-green-500 transition flex-shrink-0" 
                            onclick="jumpToImage({{ $index }})"
                        >
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Product Details -->
        <div>
            <div class="mb-4">
                <span class="inline-block bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 px-4 py-2 rounded-full font-bold">
                    {{ $product->category->name }}
                </span>
            </div>

            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-4">{{ $product->name }}</h1>

            <div class="flex items-center mb-6">
                <span class="text-4xl font-bold text-green-600 mr-4">
                    Rp{{ number_format($product->price, 0, ',', '.') }}
                </span>
                <span class="text-lg text-gray-600 dark:text-gray-300">
                    @if($product->stock > 0)
                        <span class="text-green-600 dark:text-green-400 font-bold"><i class="fas fa-check-circle mr-2"></i>{{ $product->stock }} Tersedia</span>
                    @else
                        <span class="text-red-600 dark:text-red-400 font-bold"><i class="fas fa-times-circle mr-2"></i>Stok Habis</span>
                    @endif
                </span>
            </div>

            <!-- Description -->
            <div class="mb-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Deskripsi Produk</h3>
                <p class="text-gray-600 dark:text-gray-300 text-lg leading-relaxed">{{ $product->description }}</p>
            </div>

            <!-- Specifications Table -->
            @if($product->specifications->count() > 0)
                <div class="mb-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Spesifikasi Produk</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full border-collapse border border-gray-300 dark:border-gray-600">
                            <tbody>
                                @foreach($product->specifications as $spec)
                                    <tr>
                                        <td class="border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 px-4 py-3 font-bold text-gray-900 dark:text-white w-1/3">
                                            {{ $spec->key }}
                                        </td>
                                        <td class="border border-gray-300 dark:border-gray-600 px-4 py-3 text-gray-700 dark:text-gray-300">
                                            {{ $spec->value }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Add to Cart Form -->
            @auth
                @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="mb-6">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">

                        <div class="flex items-center gap-4 mb-4">
                            <label class="text-gray-700 dark:text-gray-300 font-bold">Jumlah:</label>
                            <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700">
                                <button type="button" onclick="decrementQty()" class="px-4 py-2 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-16 text-center border-l border-r border-gray-300 dark:border-gray-600 py-2 bg-white dark:bg-gray-700 text-gray-900 dark:text-white" required>
                                <button type="button" onclick="incrementQty({{ $product->stock }})" class="px-4 py-2 text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-600">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 transition text-lg">
                            <i class="fas fa-shopping-cart mr-2"></i>Tambah ke Keranjang
                        </button>
                    </form>
                @endif
            @else
                <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
                    <p class="text-blue-900 dark:text-blue-200">Silakan <a href="{{ route('login') }}" class="font-bold hover:underline">login</a> untuk membeli produk ini</p>
                </div>
            @endauth

            <!-- Share -->
            <div class="flex gap-4">
                <button onclick="navigator.share({title:'{{ $product->name }}', text:'{{ $product->description }}', url:window.location.href})" class="flex-1 bg-blue-500 text-white font-bold py-2 rounded-lg hover:bg-blue-600">
                    <i class="fas fa-share-alt mr-2"></i>Bagikan
                </button>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    @if($relatedProducts->count() > 0)
        <div class="mt-12">
            <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Produk Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="h-40 bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-image text-3xl text-gray-400 dark:text-gray-500"></i>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold text-gray-900 dark:text-white mb-2 line-clamp-2">{{ $related->name }}</h3>
                            <span class="text-xl font-bold text-green-600">Rp{{ number_format($related->price, 0, ',', '.') }}</span>
                            <a href="{{ route('products.show', $related->slug) }}" class="block mt-3 text-center bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-lg transition">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

<script>
// Image gallery variables
let currentImageIndex = 0;
let allImages = [];

// Initialize all images on page load
document.addEventListener('DOMContentLoaded', function() {
    @if($product->images->count() > 0)
        allImages = [
            @foreach($product->images as $index => $image)
                '{{ asset('storage/' . $image->image_path) }}'{{ !$loop->last ? ',' : '' }}
            @endforeach
        ];
    @elseif($product->image)
        allImages = ['{{ asset('storage/' . $product->image) }}'];
    @endif

    if (allImages.length > 0) {
        document.getElementById('imageTotal').textContent = allImages.length;
    }

    // Keyboard navigation
    document.addEventListener('keydown', function(event) {
        const lightbox = document.getElementById('lightbox');
        if (lightbox.classList.contains('hidden')) return;
        
        if (event.key === 'ArrowLeft') prevImage();
        if (event.key === 'ArrowRight') nextImage();
        if (event.key === 'Escape') closeLightbox();
    });
});

function changeImage(src, index = 0) {
    document.getElementById('mainImage').src = src;
    currentImageIndex = index;
}

function openLightbox(index = 0) {
    if (allImages.length === 0) return;
    
    currentImageIndex = index;
    document.getElementById('lightboxImage').src = allImages[currentImageIndex];
    document.getElementById('imageCounter').textContent = currentImageIndex + 1;
    document.getElementById('lightbox').classList.remove('hidden');
    document.body.style.overflow = 'hidden'; // Disable scroll
}

function closeLightbox() {
    document.getElementById('lightbox').classList.add('hidden');
    document.body.style.overflow = 'auto'; // Enable scroll
}

function nextImage() {
    if (currentImageIndex < allImages.length - 1) {
        currentImageIndex++;
        updateLightbox();
    }
}

function prevImage() {
    if (currentImageIndex > 0) {
        currentImageIndex--;
        updateLightbox();
    }
}

function jumpToImage(index) {
    currentImageIndex = index;
    updateLightbox();
}

function updateLightbox() {
    document.getElementById('lightboxImage').src = allImages[currentImageIndex];
    document.getElementById('imageCounter').textContent = currentImageIndex + 1;
    document.getElementById('mainImage').src = allImages[currentImageIndex];
}

function incrementQty(max) {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decrementQty() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

// Close lightbox when clicking outside the image
document.addEventListener('DOMContentLoaded', function() {
    const lightbox = document.getElementById('lightbox');
    if (lightbox) {
        lightbox.addEventListener('click', function(event) {
            if (event.target === lightbox) {
                closeLightbox();
            }
        });
    }
});
</script>
@endsection
