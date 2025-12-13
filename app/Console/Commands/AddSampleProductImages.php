<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class AddSampleProductImages extends Command
{
    protected $signature = 'app:add-sample-product-images';
    protected $description = 'Add sample images to products that lack images';

    public function handle()
    {
        // Get all products without images
        $productsWithoutImages = Product::whereDoesntHave('images')->get();

        if ($productsWithoutImages->isEmpty()) {
            $this->info('Semua produk sudah memiliki images.');
            return;
        }

        $this->info('Menambahkan sample images untuk ' . $productsWithoutImages->count() . ' produk...');

        foreach ($productsWithoutImages as $product) {
            // Create dummy image paths for demonstration
            for ($i = 0; $i < 3; $i++) {
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => 'products/sample_' . $product->id . '_' . ($i + 1) . '.webp',
                    'is_primary' => $i === 0,
                    'order' => $i,
                ]);
                $this->line("✓ Ditambahkan image " . ($i + 1) . " untuk " . $product->name);
            }

            // Update legacy image field
            $product->update(['image' => 'products/sample_' . $product->id . '_1.webp']);
        }

        $this->info('✓ Semua sample images berhasil ditambahkan!');
        $this->info('Catatan: Anda perlu menambahkan file images sebenarnya ke folder storage/app/public/products/');
    }
}
