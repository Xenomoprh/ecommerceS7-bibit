<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;
use Illuminate\Http\UploadedFile;

class TestProductUpdate extends Command
{
    protected $signature = 'app:test-product-update';
    protected $description = 'Test product update with image upload';

    public function handle()
    {
        $this->info('Testing product update with images...');

        $product = Product::first();
        if (!$product) {
            $this->error('No product found');
            return;
        }

        $this->info("Testing with product: {$product->name} (ID: {$product->id})");

        // Get test image
        $sourcePath = storage_path('app/public/products/sample_2_1.webp');
        if (!file_exists($sourcePath)) {
            $this->error('Test image not found');
            return;
        }

        // Create temp file for upload
        $tempPath = storage_path('app/public/products/temp_upload_test.webp');
        copy($sourcePath, $tempPath);

        try {
            // Simulate form submission
            $uploadedFile = new UploadedFile(
                $tempPath,
                'test.webp',
                'image/webp',
                null,
                true
            );

            // Create request data
            $data = [
                'name' => $product->name . ' Updated',
                'description' => $product->description,
                'price' => $product->price,
                'stock' => $product->stock,
                'category_id' => $product->category_id,
            ];

            $this->info("\nSimulating form data:");
            foreach ($data as $key => $value) {
                $this->line("  $key: $value");
            }

            // Make request
            $response = $this->actingAs(\App\Models\User::find(1), 'web')
                ->put(route('admin.products.update', $product->id), array_merge($data, [
                    'images' => [$uploadedFile],
                ]));

            if ($response->getStatusCode() === 302) {
                $this->info('✓ Update successful! Redirected.');
                
                // Check if images were saved
                $updated = Product::find($product->id);
                $this->line("Images count: {$updated->images->count()}");
                
                foreach ($updated->images as $image) {
                    $this->line("  - {$image->image_path}");
                }
            } else {
                $this->error('❌ Update failed with status: ' . $response->getStatusCode());
                $this->line($response->getContent());
            }

        } catch (\Exception $e) {
            $this->error('❌ Test failed: ' . $e->getMessage());
            $this->line($e->getTraceAsString());
        } finally {
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }
        }
    }
}
