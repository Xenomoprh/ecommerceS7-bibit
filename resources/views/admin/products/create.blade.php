@extends('admin.layout')

@section('page-title', 'Tambah Produk')

@section('title', 'Tambah Produk - Admin Cyrus')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Tambah Produk Baru</h2>

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div>
                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Nama Produk *</label>
                    <input type="text" name="name" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 @error('name') border-red-500 @enderror" required>
                    @error('name')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Kategori *</label>
                    <select name="category_id" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 @error('category_id') border-red-500 @enderror" required>
                        <option value="" class="text-gray-900">Pilih Kategori</option>
                        @foreach(\App\Models\Category::all() as $category)
                            <option value="{{ $category->id }}" class="text-gray-900">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Harga *</label>
                    <input type="number" name="price" step="0.01" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 @error('price') border-red-500 @enderror" required>
                    @error('price')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Stok *</label>
                    <input type="number" name="stock" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 @error('stock') border-red-500 @enderror" required>
                    @error('stock')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Foto Produk (Multiple)</label>
                    <input type="file" name="images[]" accept="image/*" multiple class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 @error('images') border-red-500 @enderror">
                    <p class="text-gray-600 dark:text-gray-400 text-sm mt-2">
                        <i class="fas fa-info-circle mr-1"></i>Anda bisa upload multiple foto. Format: JPG, PNG, GIF, WebP. Max 5MB per file.
                    </p>
                    <p class="text-green-600 dark:text-green-400 text-sm mt-1">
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
                    <label class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Deskripsi Produk</label>
                    <textarea name="description" rows="5" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600 @error('description') border-red-500 @enderror" placeholder="Deskripsi detail produk..."></textarea>
                    @error('description')
                        <span class="text-red-500 text-sm">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Specifications -->
        <div class="mt-8 pt-8 border-t dark:border-gray-700">
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">
                <i class="fas fa-table mr-2"></i>Spesifikasi Produk
            </h3>

            <div id="specifications" class="space-y-4">
                <div class="specification-row grid grid-cols-2 gap-4">
                    <div>
                        <input type="text" name="specifications[0][key]" placeholder="Contoh: Tinggi Bibit" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                    </div>
                    <div class="flex gap-2">
                        <input type="text" name="specifications[0][value]" placeholder="Contoh: 20-30 cm" class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                        <button type="button" onclick="removeSpecification(0)" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="button" onclick="addSpecification()" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                <i class="fas fa-plus mr-2"></i>Tambah Spesifikasi
            </button>
        </div>

        <!-- Submit -->
        <div class="mt-8 flex gap-4">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg transition">
                <i class="fas fa-save mr-2"></i>Simpan Produk
            </button>
            <a href="{{ route('admin.products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-8 rounded-lg transition">
                <i class="fas fa-times mr-2"></i>Batal
            </a>
        </div>
    </form>
</div>

<script>
let specCount = 1;

function addSpecification() {
    const container = document.getElementById('specifications');
    const html = `
        <div class="specification-row grid grid-cols-2 gap-4">
            <div>
                <input type="text" name="specifications[${specCount}][key]" placeholder="Contoh: Tinggi Bibit" class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
            </div>
            <div class="flex gap-2">
                <input type="text" name="specifications[${specCount}][value]" placeholder="Contoh: 20-30 cm" class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                <button type="button" onclick="removeSpecification(${specCount})" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg transition">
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
