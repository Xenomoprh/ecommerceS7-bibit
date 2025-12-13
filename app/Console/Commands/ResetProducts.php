<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use App\Models\ProductImage;

class ResetProducts extends Command
{
    protected $signature = 'app:reset-products';
    protected $description = 'Reset products and add sample products with images';

    public function handle()
    {
        // Disable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=0');

        // Delete all products and related data
        ProductImage::truncate();
        Product::truncate();

        // Re-enable foreign key checks
        \DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->info('Products truncated.');

        // Create sample products
        $products = [
            [
                'name' => 'Durian',
                'category_id' => 1,
                'description' => 'Durian premium berkualitas tinggi dengan rasa yang manis dan legit',
                'price' => 50000,
                'stock' => 100,
                'image_count' => 3,
            ],
            [
                'name' => 'Mangga Harum Manis',
                'category_id' => 1,
                'description' => 'Mangga harum manis pilihan dengan ukuran besar dan manis',
                'price' => 35000,
                'stock' => 150,
                'image_count' => 3,
            ],
            [
                'name' => 'Rambutan Merah',
                'category_id' => 1,
                'description' => 'Rambutan merah segar dengan daging yang putih dan berair',
                'price' => 25000,
                'stock' => 200,
                'image_count' => 2,
            ],
        ];

        foreach ($products as $data) {
            $image_count = $data['image_count'];
            unset($data['image_count']);
            
            $slug = \Str::slug($data['name']);
            $data['slug'] = $slug;

            $product = Product::create($data);

            // Add sample images for each product
            for ($i = 1; $i <= $image_count; $i++) {
                $image_path = 'products/sample_' . $product->id . '_' . $i . '.webp';
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $image_path,
                    'is_primary' => $i === 1,
                    'order' => $i - 1,
                ]);
            }

            // Update legacy image field
            $product->update(['image' => 'products/sample_' . $product->id . '_1.webp']);

            $this->line("✓ Created: {$product->name} with {$image_count} images");
        }

        $this->info('✓ All sample products created successfully!');
    }
}
