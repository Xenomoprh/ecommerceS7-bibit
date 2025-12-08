@extends('admin.layout')

@section('page-title', 'Produk')

@section('title', 'Produk - Admin Cyrus')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.products.create') }}" class="bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 inline-block">
        <i class="fas fa-plus mr-2"></i>Tambah Produk Baru
    </a>
</div>

@if($products->count() > 0)
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left">Gambar</th>
                        <th class="px-6 py-3 text-left">Nama Produk</th>
                        <th class="px-6 py-3 text-left">Kategori</th>
                        <th class="px-6 py-3 text-right">Harga</th>
                        <th class="px-6 py-3 text-center">Stok</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4">
                                <div class="w-12 h-12 bg-gray-200 rounded overflow-hidden">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <i class="fas fa-image text-gray-400 flex items-center justify-center h-full"></i>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $product->name }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $product->category->name }}</td>
                            <td class="px-6 py-4 text-right font-bold text-green-600">Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 text-center">
                                <span class="@if($product->stock > 0) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif px-3 py-1 rounded-full font-bold">
                                    {{ $product->stock }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="text-blue-600 hover:text-blue-700 font-bold mr-4">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus produk?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-700 font-bold">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $products->links() }}
    </div>
@else
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-box text-6xl text-gray-300 mb-4"></i>
        <p class="text-2xl font-bold text-gray-600">Belum ada produk</p>
        <p class="text-gray-500 mt-2">Mulai dengan membuat produk baru</p>
        <a href="{{ route('admin.products.create') }}" class="inline-block mt-6 bg-green-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Tambah Produk
        </a>
    </div>
@endif
@endsection
