@extends('admin.layout')

@section('page-title', 'Kategori Produk')

@section('title', 'Kategori - Admin Cyrus')

@section('content')
<div class="mb-8">
    <a href="{{ route('admin.categories.create') }}" class="bg-green-600 text-white font-bold py-3 px-6 rounded-lg hover:bg-green-700 inline-block">
        <i class="fas fa-plus mr-2"></i>Tambah Kategori Baru
    </a>
</div>

@if($categories->count() > 0)
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left">Nama Kategori</th>
                        <th class="px-6 py-3 text-left">Slug</th>
                        <th class="px-6 py-3 text-left">Deskripsi</th>
                        <th class="px-6 py-3 text-left">Jumlah Produk</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr class="border-b hover:bg-gray-50 transition">
                            <td class="px-6 py-4 font-bold text-gray-900">{{ $category->name }}</td>
                            <td class="px-6 py-4 text-gray-700">{{ $category->slug }}</td>
                            <td class="px-6 py-4 text-gray-600">{{ Str::limit($category->description, 50) }}</td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full font-bold">
                                    {{ $category->products()->count() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" class="text-blue-600 hover:text-blue-700 font-bold mr-4">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus kategori?')">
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
@else
    <div class="bg-white rounded-lg shadow-lg p-12 text-center">
        <i class="fas fa-list text-6xl text-gray-300 mb-4"></i>
        <p class="text-2xl font-bold text-gray-600">Belum ada kategori</p>
        <p class="text-gray-500 mt-2">Mulai dengan membuat kategori baru</p>
        <a href="{{ route('admin.categories.create') }}" class="inline-block mt-6 bg-green-600 text-white font-bold py-3 px-8 rounded-lg hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Tambah Kategori
        </a>
    </div>
@endif
@endsection
