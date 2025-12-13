<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\UploadedFile;
use App\Helpers\ImageHelper;

class TestImageUpload extends Command
{
    protected $signature = 'app:test-image-upload';
    protected $description = 'Test image upload and conversion';

    public function handle()
    {
        $this->info('Testing image upload functionality...');

        // Create a test image file
        $testImagePath = storage_path('app/public/products/test_input.webp');
        $realImagePath = storage_path('app/public/products/sample_1_1.webp');

        if (!file_exists($realImagePath)) {
            $this->error('Sample image not found!');
            return;
        }

        // Copy sample image as test input
        copy($realImagePath, $testImagePath);
        $this->line("✓ Created test image: $testImagePath");

        // Try to upload it using ImageHelper
        try {
            // Create a fake uploaded file
            $uploadedFile = new UploadedFile(
                $testImagePath,
                'test_image.webp',
                'image/webp',
                null,
                true
            );

            $this->info("\nConverting image...");
            $this->line("  Input: " . $uploadedFile->getClientOriginalName());
            $this->line("  Size: " . filesize($testImagePath) . " bytes");

            $path = ImageHelper::convertToWebp($uploadedFile);

            $this->info("✓ Conversion successful!");
            $this->line("  Output path: $path");
            
            $outputPath = storage_path('app/public') . '/' . $path;
            if (file_exists($outputPath)) {
                $this->line("  Output size: " . filesize($outputPath) . " bytes");
                $info = getimagesize($outputPath);
                $this->line("  Output dimensions: " . $info[0] . 'x' . $info[1]);
            } else {
                $this->error("  Output file not found!");
            }

        } catch (\Exception $e) {
            $this->error('❌ Conversion failed!');
            $this->error('Error: ' . $e->getMessage());
            $this->error('Trace: ' . $e->getTraceAsString());
        }

        // Cleanup
        if (file_exists($testImagePath)) {
            unlink($testImagePath);
        }

        $this->info("\nTest completed.");
    }
}
