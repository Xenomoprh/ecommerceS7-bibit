@extends('layouts.app')

@section('title', 'Debug - Test Form')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6">Test Form Submission</h1>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
            <h3 class="text-red-800 font-bold mb-3">Errors:</h3>
            <ul class="list-disc list-inside text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded-lg shadow">
        @csrf

        <div class="mb-4">
            <label class="block font-bold mb-2">Nama Produk</label>
            <input type="text" name="name" value="Test Produk {{ now()->timestamp }}" class="w-full px-4 py-2 border rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-2">Kategori</label>
            <select name="category_id" class="w-full px-4 py-2 border rounded" required>
                <option value="1">Bibit Unggul</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-2">Harga</label>
            <input type="number" name="price" value="50000" step="0.01" class="w-full px-4 py-2 border rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-2">Stok</label>
            <input type="number" name="stock" value="100" class="w-full px-4 py-2 border rounded" required>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-2">Deskripsi</label>
            <textarea name="description" class="w-full px-4 py-2 border rounded" required>Test Description</textarea>
        </div>

        <div class="mb-4">
            <label class="block font-bold mb-2">Images (Optional)</label>
            <input type="file" name="images[]" multiple accept="image/*" class="w-full px-4 py-2 border rounded">
        </div>

        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded font-bold">
            Submit Test
        </button>
    </form>
</div>
@endsection
