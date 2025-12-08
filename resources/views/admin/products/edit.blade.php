@extends('admin.layout')

@section('page-title', 'Edit Produk')

@section('title', 'Edit Produk - Admin Cyrus')

@section('content')
<div class="bg-white rounded-lg shadow-lg p-8">
    <h2 class="text-2xl font-bold text-gray-900 mb-6">Edit Produk: {{ $product->name }}</h2>

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div>
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Nama Produk *</label>
                    <input type="text" name="name" value="{{ $product->name }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600 @error('name') border-red-500 @enderror" required>
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Kategori *</label>
                    <select name="category_id" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600 @error('category_id') border-red-500 @enderror" required>
                        <option value="">Pilih Kategori</option>
                        @foreach(\App\Models\Category::all() as $category)
                            <option value="{{ $category->id }}" @if($product->category_id == $category->id) selected @endif>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Harga *</label>
                    <input type="number" name="price" step="0.01" value="{{ $product->price }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600 @error('price') border-red-500 @enderror" required>
                    @error('price')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Stok *</label>
                    <input type="number" name="stock" value="{{ $product->stock }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600 @error('stock') border-red-500 @enderror" required>
                    @error('stock')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Foto Produk (Multiple)</label>
                    @if($product->images->isNotEmpty())
                        <div class="mb-3">
                            <p class="text-gray-700 font-bold mb-2">Foto Saat Ini:</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                @foreach($product->images as $image)
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="Product" class="w-full h-24 object-cover rounded-lg">
                                        @if($image->is_primary)
                                            <div class="absolute top-1 right-1 bg-green-500 text-white px-2 py-1 rounded text-xs font-bold">
                                                <i class="fas fa-star mr-1"></i>Utama
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <input type="file" name="images[]" accept="image/*" multiple class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600 @error('images') border-red-500 @enderror">
                    <p class="text-gray-600 text-sm mt-2">
                        <i class="fas fa-info-circle mr-1"></i>Upload foto baru akan mengganti semua foto lama. Format: JPG, PNG, GIF, WebP. Max 5MB per file.
                    </p>
                    <p class="text-green-600 text-sm mt-1">
                        <i class="fas fa-check mr-1"></i>Foto akan otomatis dikonversi ke WebP untuk performa lebih baik.
                    </p>
                    @error('images')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <div class="mb-6">
                    <label class="block text-gray-700 font-bold mb-2">Deskripsi Produk</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600 @error('description') border-red-500 @enderror">{{ $product->description }}</textarea>
                    @error('description')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Specifications -->
        <div class="mt-8 pt-8 border-t">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-table mr-2"></i>Spesifikasi Produk
            </h3>

            <div id="specifications" class="space-y-4">
                @forelse($product->specifications as $index => $spec)
                    <div class="specification-row grid grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="specifications[{{ $index }}][key]" value="{{ $spec->key }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                        </div>
                        <div class="flex gap-2">
                            <input type="text" name="specifications[{{ $index }}][value]" value="{{ $spec->value }}" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                            <button type="button" onclick="removeSpecification({{ $index }})" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="specification-row grid grid-cols-2 gap-4">
                        <div>
                            <input type="text" name="specifications[0][key]" placeholder="Contoh: Tinggi Bibit" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                        </div>
                        <div class="flex gap-2">
                            <input type="text" name="specifications[0][value]" placeholder="Contoh: 20-30 cm" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                            <button type="button" onclick="removeSpecification(0)" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                @endforelse
            </div>

            <button type="button" onclick="addSpecification()" class="mt-4 bg-blue-600 text-white font-bold py-2 px-6 rounded-lg hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i>Tambah Spesifikasi
            </button>
        </div>

        <!-- Submit -->
        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-700 transition">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white font-bold py-3 px-8 rounded-lg hover:bg-gray-600 transition">
                <i class="fas fa-times mr-2"></i>Batal
            </a>
        </div>
    </form>
</div>

<script>
let specCount = {{ $product->specifications->count() }};

function addSpecification() {
    const container = document.getElementById('specifications');
    const html = `
        <div class="specification-row grid grid-cols-2 gap-4">
            <div>
                <input type="text" name="specifications[${specCount}][key]" placeholder="Contoh: Tinggi Bibit" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
            </div>
            <div class="flex gap-2">
                <input type="text" name="specifications[${specCount}][value]" placeholder="Contoh: 20-30 cm" class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600">
                <button type="button" onclick="removeSpecification(${specCount})" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    specCount++;
}

function removeSpecification(index) {
    const row = event.target.closest('.specification-row');
    row.remove();
}
</script>
@endsection
