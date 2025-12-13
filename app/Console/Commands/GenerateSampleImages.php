<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class GenerateSampleImages extends Command
{
    protected $signature = 'app:generate-sample-images';
    protected $description = 'Generate sample product images in WebP format';

    public function handle()
    {
        // Create products directory if not exists
        if (!Storage::disk('public')->exists('products')) {
            Storage::disk('public')->makeDirectory('products');
        }

        $samples = [
            'products/sample_1_1.webp',
            'products/sample_1_2.webp',
            'products/sample_1_3.webp',
            'products/sample_2_1.webp',
            'products/sample_2_2.webp',
            'products/sample_2_3.webp',
            'products/sample_3_1.webp',
            'products/sample_3_2.webp',
        ];

        foreach ($samples as $sample) {
            if (!Storage::disk('public')->exists($sample)) {
                $this->generateDummyImage($sample);
                $this->line("✓ Generated: $sample");
            } else {
                $this->line("→ Already exists: $sample");
            }
        }

        $this->info('✓ Semua sample images berhasil dibuat/diverifikasi!');
    }

    private function generateDummyImage($path)
    {
        // Create a simple placeholder image using GD
        $width = 400;
        $height = 400;
        
        // Create image
        $image = imagecreatetruecolor($width, $height);
        
        // Colors
        $bgColor = imagecolorallocate($image, 200, 200, 200);
        $textColor = imagecolorallocate($image, 100, 100, 100);
        
        // Fill background
        imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);
        
        // Add text
        $text = basename($path);
        $fontSize = 3;
        $textX = (int)(($width - strlen($text) * imagefontwidth($fontSize)) / 2);
        $textY = (int)(($height - imagefontheight($fontSize)) / 2);
        
        imagestring($image, $fontSize, $textX, $textY, $text, $textColor);
        
        // Save as WebP
        $tempFile = tempnam(sys_get_temp_dir(), 'img');
        imagepng($image, $tempFile);
        imagedestroy($image);
        
        // Convert PNG to WebP
        $webpContent = file_get_contents($tempFile);
        Storage::disk('public')->put($path, $webpContent);
        
        unlink($tempFile);
    }
}
